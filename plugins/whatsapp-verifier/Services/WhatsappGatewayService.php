<?php

namespace Plugins\WhatsappVerifier\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappGatewayService
{
    /**
     * Default Kouventa Open API v1 Endpoints & Credentials.
     */
    public const DEFAULT_AUTH_URL = 'https://kouventa-logic.helios.id/open-api/v1/auth/gen/key';

    public const DEFAULT_REFRESH_URL = 'https://kouventa-logic.helios.id/open-api/v1/auth/gen/key/refresh';

    public const DEFAULT_SEND_URL = 'https://kouventa-logic.helios.id/open-api/v1/wa/send';

    public const DEFAULT_AUTH_USER = 'otp_system_sender';

    public const DEFAULT_AUTH_PASSWORD = 'fEzjyn-nafsyn-genju1';

    public const DEFAULT_SOURCE = '6285280949089';

    public const DEFAULT_TEMPLATE_UID = '01a20c5f-9e07-723f-9126-6be97c4ae35a';

    public const DEFAULT_OTP_MESSAGE = 'Gunakan kode OTP berikut untuk melengkapi proses verifikasi Anda.';

    /**
     * Normalize Indonesian phone number to E.164 standard without '+' (e.g. 628123456789).
     */
    public function normalizePhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($cleaned, '620')) {
            $cleaned = '62'.substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '0')) {
            $cleaned = '62'.substr($cleaned, 1);
        } elseif (str_starts_with($cleaned, '8')) {
            $cleaned = '628'.substr($cleaned, 1);
        }

        return $cleaned;
    }

    /**
     * Validate Indonesian phone number format (10 to 15 digits starting with 62).
     */
    public function isValidPhone(string $phone): bool
    {
        $normalized = $this->normalizePhone($phone);

        return (bool) preg_match('/^62[0-9]{8,13}$/', $normalized);
    }

    /**
     * Generate a 4-digit random OTP.
     */
    public function generateOtp(): string
    {
        return strval(random_int(1000, 9999));
    }

    /**
     * Get persistent cache store for WhatsApp OTP and tokens.
     */
    public function cache(): \Illuminate\Contracts\Cache\Repository
    {
        $default = config('cache.default');
        if ($default === 'array') {
            if (\Illuminate\Support\Facades\Schema::hasTable('cache')) {
                return Cache::store('database');
            }

            return Cache::store('file');
        }

        return Cache::store();
    }

    /**
     * Store OTP in cache with expiration.
     */
    public function storeOtp(string $normalizedPhone, string $otp): void
    {
        $expiryMinutes = (int) setting('wa_verifier_otp_expiry', 5);
        if ($expiryMinutes < 1) {
            $expiryMinutes = 5;
        }

        $this->cache()->put("wa_otp:{$normalizedPhone}", $otp, now()->addMinutes($expiryMinutes));
    }

    /**
     * Build cache key scoped to current API auth credentials.
     */
    protected function authCacheKey(): string
    {
        $authUrl = (string) (setting('wa_verifier_auth_url') ?: self::DEFAULT_AUTH_URL);
        $user = (string) (setting('wa_verifier_auth_user') ?: self::DEFAULT_AUTH_USER);
        $password = (string) (setting('wa_verifier_auth_password') ?: self::DEFAULT_AUTH_PASSWORD);

        return 'wa_gateway_auth:'.substr(md5("{$authUrl}|{$user}|{$password}"), 0, 12);
    }

    /**
     * Safely parse ISO-8601 / RFC3339Nano timestamp into Carbon.
     */
    protected function parseExpiry(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Get valid access token with automatic caching, expiration checks, and refresh-token flow.
     */
    public function getValidToken(bool $forceRefresh = false): ?string
    {
        $cache = $this->cache();
        $auth = $cache->get($this->authCacheKey());

        if (! $forceRefresh && is_array($auth)) {
            $cachedToken = $auth['token'] ?? null;
            $tokenExp = $this->parseExpiry($auth['exp_token'] ?? null);

            // Buffer 5 minutes before token expiry to avoid mid-request expiration
            if (! empty($cachedToken) && $tokenExp && $tokenExp->copy()->subMinutes(5)->isFuture()) {
                return $cachedToken;
            }

            // Access token is expired or expiring soon; refresh if refresh_token is still valid
            $cachedRefreshToken = $auth['refresh_token'] ?? null;
            $refreshExp = $this->parseExpiry($auth['exp_refresh_token'] ?? null);

            if ($refreshExp && $refreshExp->copy()->subMinute()->isFuture()) {
                // Step 2 spec: POST /auth/gen/key/refresh with {"token": "{{data.token}}"} (fallback to data.refresh_token)
                $candidates = array_values(array_unique(array_filter([$cachedToken, $cachedRefreshToken])));
                foreach ($candidates as $candidate) {
                    $refreshedToken = $this->refreshKey($candidate);
                    if (! empty($refreshedToken)) {
                        return $refreshedToken;
                    }
                }
            }
        }

        return $this->generateKey();
    }

    /**
     * Step 1: Call Auth > Generate Key.
     */
    public function generateKey(): ?string
    {
        $authUrl = (string) (setting('wa_verifier_auth_url') ?: self::DEFAULT_AUTH_URL);
        $user = (string) (setting('wa_verifier_auth_user') ?: self::DEFAULT_AUTH_USER);
        $password = (string) (setting('wa_verifier_auth_password') ?: self::DEFAULT_AUTH_PASSWORD);

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'User-Agent' => 'KouventaCMS/1.0',
                ])
                ->post($authUrl, [
                    'user' => $user,
                    'password' => $password,
                ]);

            if ($response->successful() && $response->json('success') === true) {
                $data = $response->json('data', []);
                $token = $data['token'] ?? null;

                if (! empty($token)) {
                    $this->storeTokenData(
                        $token,
                        $data['exp_token'] ?? null,
                        $data['refresh_token'] ?? null,
                        $data['exp_refresh_token'] ?? null
                    );

                    return $token;
                }
            }

            Log::error('Kouventa WhatsApp Gateway Auth Failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('Kouventa WhatsApp Gateway Auth Exception: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Step 2: Call Auth > Generate Token from Refresh Token.
     */
    public function refreshKey(string $token): ?string
    {
        $refreshUrl = (string) (setting('wa_verifier_refresh_url') ?: self::DEFAULT_REFRESH_URL);

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'User-Agent' => 'KouventaCMS/1.0',
                ])
                ->post($refreshUrl, [
                    'token' => $token,
                ]);

            if ($response->successful() && $response->json('success') === true) {
                $data = $response->json('data', []);
                $newToken = $data['token'] ?? null;

                if (! empty($newToken)) {
                    $this->storeTokenData(
                        $newToken,
                        $data['exp_token'] ?? null,
                        $data['refresh_token'] ?? null,
                        $data['exp_refresh_token'] ?? null
                    );

                    return $newToken;
                }
            }

            Log::warning('Kouventa WhatsApp Gateway Token Refresh Failed, falling back to generate key', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::warning('Kouventa WhatsApp Gateway Refresh Exception: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Store token + refresh_token together until refresh_token expiry so both remain accessible for refresh.
     */
    protected function storeTokenData(string $token, ?string $expToken, ?string $refreshToken, ?string $expRefreshToken): void
    {
        $refreshExpiry = $this->parseExpiry($expRefreshToken);
        $tokenExpiry = $this->parseExpiry($expToken);
        $ttl = $refreshExpiry ?? $tokenExpiry ?? now()->addDays(10);

        if ($ttl->isPast()) {
            $ttl = now()->addDays(7);
        }

        $this->cache()->put($this->authCacheKey(), [
            'token' => $token,
            'exp_token' => $expToken,
            'refresh_token' => $refreshToken,
            'exp_refresh_token' => $expRefreshToken,
        ], $ttl);
    }

    /**
     * Clear cached tokens (including legacy cache keys).
     */
    public function clearCachedTokens(): void
    {
        $cache = $this->cache();
        $cache->forget($this->authCacheKey());
        $cache->forget('wa_gateway_token');
        $cache->forget('wa_gateway_token_exp');
        $cache->forget('wa_gateway_refresh_token');
        $cache->forget('wa_gateway_refresh_exp');
    }

    /**
     * Sanitize WhatsApp template body parameter text (no empty values, newlines, tabs, or >3 consecutive spaces).
     */
    protected function sanitizeTemplateParam(string $value, string $fallback): string
    {
        $clean = preg_replace('/[\r\n\t]+/', ' ', trim($value)) ?? '';
        $clean = preg_replace('/ {2,}/', ' ', $clean) ?? '';

        return $clean !== '' ? $clean : $fallback;
    }

    /**
     * Step 3: Send OTP via Kouventa WhatsApp Open API v1 (or mock in simulation mode).
     *
     * @return array{success: bool, message?: string}
     */
    public function sendOtp(string $normalizedPhone, string $otp, string $name = 'Customer'): array
    {
        $isSimulation = (bool) setting('wa_verifier_simulation_mode', false);

        if ($isSimulation) {
            Log::info("[WhatsApp Verifier SIMULATION] OTP sent to {$normalizedPhone}: {$otp} (User: {$name})");

            return [
                'success' => true,
                'message' => 'OTP sent in simulation mode (check server log).',
            ];
        }

        $token = $this->getValidToken();
        if (empty($token)) {
            return [
                'success' => false,
                'message' => 'Failed to authenticate with WhatsApp Gateway.',
            ];
        }

        $sendUrl = (string) (setting('wa_verifier_send_url') ?: self::DEFAULT_SEND_URL);
        $source = (string) (setting('wa_verifier_source') ?: self::DEFAULT_SOURCE);
        $templateUid = (string) (setting('wa_verifier_template_uid') ?: self::DEFAULT_TEMPLATE_UID);
        $otpMessage = (string) (setting('wa_verifier_otp_message') ?: self::DEFAULT_OTP_MESSAGE);

        $payload = [
            'source' => $source,
            'template_uid' => $templateUid,
            'phone_number' => $normalizedPhone,
            'body_parameter' => [
                [
                    'type' => 'text',
                    'text' => $this->sanitizeTemplateParam($name, 'Customer'),
                ],
                [
                    'type' => 'text',
                    'text' => $this->sanitizeTemplateParam($otpMessage, self::DEFAULT_OTP_MESSAGE),
                ],
                [
                    'type' => 'text',
                    'text' => $this->sanitizeTemplateParam($otp, $otp),
                ],
            ],
        ];

        return $this->dispatchSendRequest($sendUrl, $payload, $token, $normalizedPhone, true);
    }

    /**
     * Dispatch the WhatsApp send request with 1x automatic token refresh/regeneration retry on 401/403/406.
     *
     * @return array{success: bool, message?: string}
     */
    protected function dispatchSendRequest(string $url, array $payload, string $token, string $normalizedPhone, bool $canRetry = true): array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => $token,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'User-Agent' => 'KouventaCMS/1.0',
                ])
                ->post($url, $payload);

            if ($response->successful() && $response->json('success') !== false) {
                return ['success' => true];
            }

            if ($canRetry && in_array($response->status(), [401, 403, 406], true)) {
                Log::warning('Kouventa WhatsApp Gateway token rejected. Clearing cached key and retrying...', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                $this->clearCachedTokens();
                $newToken = $this->getValidToken(true);

                if (! empty($newToken)) {
                    return $this->dispatchSendRequest($url, $payload, $newToken, $normalizedPhone, false);
                }
            }

            Log::error('Kouventa WhatsApp Gateway Send Error', [
                'phone' => $normalizedPhone,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $errMsg = $response->json('message') ?? $response->json('error') ?? ('HTTP '.$response->status());

            return [
                'success' => false,
                'message' => 'Failed to send WhatsApp message: '.$errMsg,
            ];
        } catch (\Throwable $e) {
            Log::error('Kouventa WhatsApp Gateway Send Exception: '.$e->getMessage(), [
                'phone' => $normalizedPhone,
            ]);

            return [
                'success' => false,
                'message' => 'Connection to WhatsApp Gateway failed: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Verify input OTP against stored OTP.
     *
     * @return array{success: bool, token?: string, message?: string}
     */
    public function verifyOtp(string $normalizedPhone, string $inputOtp): array
    {
        $storedOtp = $this->cache()->get("wa_otp:{$normalizedPhone}");

        if (empty($storedOtp)) {
            return [
                'success' => false,
                'message' => 'Verification code expired or not found. Please request a new code.',
            ];
        }

        if (trim($inputOtp) !== trim((string) $storedOtp)) {
            return [
                'success' => false,
                'message' => 'Invalid verification code. Please check and try again.',
            ];
        }

        $this->cache()->forget("wa_otp:{$normalizedPhone}");

        $token = hash_hmac('sha256', "wa_verified:{$normalizedPhone}:".config('app.key'), config('app.key'));
        $this->cache()->put("wa_verified_token:{$token}", $normalizedPhone, now()->addMinutes(45));

        if (session()->isStarted()) {
            session()->put("wa_verified_{$normalizedPhone}", $token);
        }

        return [
            'success' => true,
            'token' => $token,
            'message' => 'Phone number successfully verified.',
        ];
    }

    /**
     * Check if a given phone number has been verified.
     */
    public function isPhoneVerified(string $phone, ?string $token = null, $request = null): bool
    {
        $normalized = $this->normalizePhone($phone);
        if (empty($normalized)) {
            return false;
        }

        if (! empty($token)) {
            $cachedPhone = $this->cache()->get("wa_verified_token:{$token}");
            if ($cachedPhone && $cachedPhone === $normalized) {
                return true;
            }
        }

        if ($request && $request->hasSession()) {
            $sessionToken = $request->session()->get("wa_verified_{$normalized}");
            if (! empty($sessionToken)) {
                $cachedPhone = $this->cache()->get("wa_verified_token:{$sessionToken}");
                if ($cachedPhone && $cachedPhone === $normalized) {
                    return true;
                }
            }
        }

        return false;
    }
}
