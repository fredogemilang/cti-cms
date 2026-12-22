<?php

namespace App\Jobs;

use App\Models\WebhookDelivery;
use App\Support\SafeUrlValidator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use InvalidArgumentException;

class DeliverWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Backoff schedule in seconds (1m, 5m, 30m, 2h, 12h). */
    public const BACKOFF = [60, 300, 1800, 7200, 43200];

    public int $tries = 1; // Manual retry inside handle() lets us persist attempts.

    public function __construct(public int $deliveryId) {}

    public function handle(): void
    {
        $delivery = WebhookDelivery::with('webhook')->find($this->deliveryId);
        if (! $delivery || ! $delivery->webhook || ! $delivery->webhook->is_active) {
            return;
        }

        $webhook = $delivery->webhook;
        $body = (string) json_encode($delivery->payload);
        $secret = (string) ($webhook->signing_secret ?? '');
        $signature = hash_hmac('sha256', $body, $secret);

        $customHeaders = [];
        foreach ((array) $webhook->headers as $hKey => $hVal) {
            if (is_string($hKey) && ! in_array(strtolower($hKey), ['host', 'content-length', 'transfer-encoding'], true)) {
                $customHeaders[$hKey] = $hVal;
            }
        }

        $headers = array_merge($customHeaders, [
            'Content-Type' => 'application/json',
            'X-Webhook-Signature' => $signature,
            'X-Webhook-Event' => $delivery->event,
            'User-Agent' => 'WebCMS-Webhooks/1.0',
        ]);

        try {
            $response = SafeUrlValidator::httpClient((string) $webhook->url, 10)
                ->withHeaders($headers)
                ->withBody($body, 'application/json')
                ->post((string) $webhook->url);

            $code = $response->status();
            $delivery->response_code = $code;
            $delivery->response_body = mb_substr($response->body(), 0, 4000);
            $delivery->attempts = $delivery->attempts + 1;

            if ($response->successful()) {
                $delivery->status = 'success';
                $delivery->delivered_at = now();
                $delivery->next_retry_at = null;
            } else {
                $this->scheduleRetryOrFail($delivery);
            }
        } catch (InvalidArgumentException $e) {
            $delivery->response_code = 0;
            $delivery->response_body = mb_substr('Blocked unsafe webhook URL: '.$e->getMessage(), 0, 4000);
            $delivery->attempts = $delivery->attempts + 1;
            $delivery->status = 'failed';
            $delivery->next_retry_at = null;
        } catch (\Throwable $e) {
            $delivery->response_code = 0;
            $delivery->response_body = mb_substr($e->getMessage(), 0, 4000);
            $delivery->attempts = $delivery->attempts + 1;
            $this->scheduleRetryOrFail($delivery);
        }

        $delivery->save();
    }

    protected function scheduleRetryOrFail(WebhookDelivery $delivery): void
    {
        // After the Nth attempt fails, the next retry should use the Nth entry
        // of BACKOFF (0-indexed). attempts=1 → BACKOFF[0]=60s, attempts=2 →
        // BACKOFF[1]=300s, …, attempts=5 → no slot left → mark failed.
        $idx = $delivery->attempts - 1;
        if ($idx < 0 || $idx >= count(self::BACKOFF)) {
            $delivery->status = 'failed';
            $delivery->next_retry_at = null;

            return;
        }

        $delay = self::BACKOFF[$idx];
        $delivery->status = 'retrying';
        $delivery->next_retry_at = now()->addSeconds($delay);
        static::dispatch($delivery->id)->delay(now()->addSeconds($delay));
    }
}
