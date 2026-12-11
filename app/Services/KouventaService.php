<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class KouventaService
{
    public const MESSAGE_TEMPLATE = 'Use the following OTP to complete your Sign Up procedures.';
    public const CACHE_KEY_TOKEN = 'kouventa_auth_token';
    public const CACHE_KEY_REFRESH = 'kouventa_refresh_token';

    protected string $baseUrl;
    protected string $user;
    protected string $password;
    protected string $source;
    protected string $templateUid;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.kouventa.base_url', 'https://kouventa-logic.helios.id/open-api/v1'), '/');
        $this->user = (string) config('services.kouventa.user', '');
        $this->password = (string) config('services.kouventa.password', '');
        $this->source = (string) config('services.kouventa.source', '');
        $this->templateUid = (string) config('services.kouventa.template_uid', '');
    }

    /**
     * Normalize phone number to standard international format (e.g. 628123456789)
     * matching the WhatsApp format.
     */
    public static function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (empty($digits)) {
            return null;
        }

        if (str_starts_with($digits, '08')) {
            $digits = '628' . substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '628' . substr($digits, 1);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        // WhatsApp number length check (typically 10 to 15 digits)
        if (strlen($digits) < 10 || strlen($digits) > 15) {
            return null;
        }

        return $digits;
    }

    /**
     * Get a valid token from cache, refresh token, or generate new key.
     */
    public function getValidToken(bool $forceNew = false): ?string
    {
        if (! $forceNew) {
            $cachedToken = Cache::get(self::CACHE_KEY_TOKEN);
            if ($cachedToken) {
                return $cachedToken;
            }

            // If token expired, try refreshing with refresh token
            $refreshToken = Cache::get(self::CACHE_KEY_REFRESH);
            if ($refreshToken) {
                $refreshed = $this->refreshToken($refreshToken);
                if ($refreshed) {
                    return $refreshed;
                }
            }
        }

        // Generate brand new key
        return $this->generateKey();
    }

    /**
     * Step 1: Auth > Generate Key
     * POST /open-api/v1/auth/gen/key
     */
    public function generateKey(): ?string
    {
        try {
            $url = "{$this->baseUrl}/auth/gen/key";
            $response = Http::timeout(10)->post($url, [
                'user' => $this->user,
                'password' => $this->password,
            ]);

            if (! $response->successful()) {
                Log::error('Kouventa Generate Key HTTP Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            $body = $response->json();
            if (empty($body['success']) || empty($body['data']['token'])) {
                Log::error('Kouventa Generate Key Invalid Payload', ['body' => $body]);
                return null;
            }

            $this->storeTokens($body['data']);
            return $body['data']['token'];
        } catch (Throwable $e) {
            Log::error('Kouventa Generate Key Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Step 2: Auth > Generate Token from Refresh Token
     * POST /open-api/v1/auth/gen/key/refresh
     */
    public function refreshToken(string $token): ?string
    {
        try {
            $url = "{$this->baseUrl}/auth/gen/key/refresh";
            $response = Http::timeout(10)->post($url, [
                'token' => $token,
            ]);

            if (! $response->successful()) {
                Log::warning('Kouventa Refresh Token failed (HTTP ' . $response->status() . '). Falling back to generate key.', [
                    'body' => $response->body(),
                ]);
                return null;
            }

            $body = $response->json();
            if (empty($body['success']) || empty($body['data']['token'])) {
                return null;
            }

            $this->storeTokens($body['data']);
            return $body['data']['token'];
        } catch (Throwable $e) {
            Log::warning('Kouventa Refresh Token Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Cache the token and refresh token safely with their respective expiration.
     */
    protected function storeTokens(array $data): void
    {
        $token = $data['token'] ?? null;
        $expToken = $data['exp_token'] ?? null;
        $refreshToken = $data['refresh_token'] ?? null;
        $expRefreshToken = $data['exp_refresh_token'] ?? null;

        if ($token) {
            // Buffer expiration by 1 hour (or default 6 days if unparsable)
            $tokenTtl = now()->addDays(6);
            if ($expToken) {
                try {
                    $parsedExp = Carbon::parse($expToken)->subHour();
                    if ($parsedExp->isFuture()) {
                        $tokenTtl = $parsedExp;
                    }
                } catch (Throwable $e) {
                    // ignore parse exception
                }
            }
            Cache::put(self::CACHE_KEY_TOKEN, $token, $tokenTtl);
        }

        if ($refreshToken) {
            $refreshTtl = now()->addDays(9);
            if ($expRefreshToken) {
                try {
                    $parsedExp = Carbon::parse($expRefreshToken)->subHour();
                    if ($parsedExp->isFuture()) {
                        $refreshTtl = $parsedExp;
                    }
                } catch (Throwable $e) {
                    // ignore parse exception
                }
            }
            Cache::put(self::CACHE_KEY_REFRESH, $refreshToken, $refreshTtl);
        }
    }

    /**
     * Step 3: WhatsApp > Send Chat
     * POST /open-api/v1/wa/send
     *
     * @param string $phone Raw or normalized phone number
     * @param string $otp 4-digit OTP code
     * @param string $name User name (defaults to 'Customer')
     * @return array{success: bool, message: string, data?: mixed, raw_response?: string}
     */
    public function sendOtp(string $phone, string $otp, string $name = 'Customer', bool $isRetry = false): array
    {
        $normalizedPhone = static::normalizePhone($phone);
        if (! $normalizedPhone) {
            return [
                'success' => false,
                'message' => 'Format nomor WhatsApp tidak valid. Masukkan 10 hingga 15 digit angka.',
            ];
        }

        $token = $this->getValidToken();
        if (! $token) {
            Log::error('Kouventa WhatsApp API: Failed to obtain valid auth token.');
            return [
                'success' => false,
                'message' => 'Gagal mengotentikasi ke gateway WhatsApp. Silakan hubungi administrator.',
            ];
        }

        $userName = trim($name) !== '' ? trim($name) : 'Customer';

        // Body parameter based on Kouventa template:
        // 0: Customer Name
        // 1: Additional Text (instruction)
        // 2: Reference Code / OTP
        $payload = [
            'source' => $this->source,
            'template_uid' => $this->templateUid,
            'phone_number' => $normalizedPhone,
            'body_parameter' => [
                [
                    'type' => 'text',
                    'text' => $userName,
                ],
                [
                    'type' => 'text',
                    'text' => self::MESSAGE_TEMPLATE,
                ],
                [
                    'type' => 'text',
                    'text' => (string) $otp,
                ],
            ],
        ];

        try {
            $url = "{$this->baseUrl}/wa/send";
            // Notice: Kouventa OpenAPI requires RAW token (without "Bearer ") in Authorization header
            $headers = [
                'Authorization' => $token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];

            $response = Http::withHeaders($headers)
                ->timeout(15)
                ->post($url, $payload);

            $rawBody = $response->body();

            // Handle unauthorized or token expiration (401 or 403 or 406 with token error)
            if (($response->status() === 401 || $response->status() === 403) && ! $isRetry) {
                Log::warning('Kouventa token expired/rejected on send chat. Generating fresh token and retrying...');
                Cache::forget(self::CACHE_KEY_TOKEN);
                Cache::forget(self::CACHE_KEY_REFRESH);
                $freshToken = $this->generateKey();
                if ($freshToken) {
                    return $this->sendOtp($phone, $otp, $name, true);
                }
            }

            if (! $response->successful()) {
                Log::error('Kouventa WhatsApp API error response', [
                    'status' => $response->status(),
                    'phone' => substr($normalizedPhone, 0, 5) . '****',
                    'body' => $rawBody,
                ]);

                return [
                    'success' => false,
                    'message' => 'Gagal mengirim pesan WhatsApp dari gateway (' . $response->status() . '). Silakan coba lagi.',
                    'raw_response' => $rawBody,
                ];
            }

            $data = $response->json();

            if (is_array($data) && isset($data['success']) && $data['success'] === false) {
                $errMsg = $data['message'] ?? 'Gateway menolak pengiriman pesan.';
                Log::warning('Kouventa API returned success=false', ['payload' => $data]);
                return [
                    'success' => false,
                    'message' => $errMsg,
                    'raw_response' => $rawBody,
                ];
            }

            return [
                'success' => true,
                'message' => 'Kode OTP berhasil dikirim ke nomor WhatsApp Anda.',
                'data' => $data,
                'raw_response' => $rawBody,
            ];
        } catch (Throwable $e) {
            Log::error('Kouventa WhatsApp API exception: ' . $e->getMessage(), [
                'phone' => substr($normalizedPhone, 0, 5) . '****',
                'exception' => $e,
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghubungi server WhatsApp gateway. Silakan coba lagi.',
                'raw_response' => $e->getMessage(),
            ];
        }
    }
}