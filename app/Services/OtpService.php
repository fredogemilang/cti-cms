<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OtpService
{
    public const OTP_TTL_SECONDS = 300; // 5 minutes
    public const RESEND_COOLDOWN_SECONDS = 60; // 60 seconds
    public const MAX_VERIFY_ATTEMPTS = 5;
    public const MAX_SEND_PER_WINDOW = 5;
    public const SEND_WINDOW_SECONDS = 600; // 10 minutes
    public const VERIFIED_STATUS_TTL_SECONDS = 900; // 15 minutes

    protected KouventaService $kouventa;

    public function __construct(?KouventaService $kouventa = null)
    {
        $this->kouventa = $kouventa ?? app(KouventaService::class);
    }

    /**
     * Generate 4-digit numeric OTP using secure random_int.
     */
    public function generateOtp(): string
    {
        return (string) random_int(1000, 9999);
    }

    /**
     * Hash OTP with application key for secure server-side storage.
     */
    public function hashOtp(string $otp): string
    {
        $key = config('app.key') ?: 'hms-otp-default-secret-salt';
        return hash_hmac('sha256', (string) $otp, $key);
    }

    /**
     * Send OTP to WhatsApp number via Kouventa.
     *
     * @return array{success: bool, message: string, cooldown?: int, remaining_cooldown?: int}
     */
    public function sendOtp(
        string $rawPhone,
        string $formContext = 'free-trial',
        string $name = 'Customer',
        ?string $clientIp = null,
        ?string $pageUrl = null
    ): array {
        $normalizedPhone = KouventaService::normalizePhone($rawPhone);
        if (! $normalizedPhone) {
            $this->logActivity('invalid_phone', [
                'phone_number' => $rawPhone,
                'user_name' => $name,
                'ip_address' => $clientIp,
                'form_page_url' => $pageUrl,
            ]);

            return [
                'success' => false,
                'message' => 'Format nomor WhatsApp tidak valid. Masukkan nomor yang benar (contoh: 08123456789).',
            ];
        }

        // 1. Check Resend Cooldown
        $cooldownKey = $this->getCooldownKey($formContext, $normalizedPhone);
        $cooldownUntil = Cache::get($cooldownKey);
        if ($cooldownUntil && $cooldownUntil > time()) {
            $remaining = $cooldownUntil - time();
            return [
                'success' => false,
                'message' => "Silakan tunggu {$remaining} detik sebelum meminta kode OTP kembali.",
                'remaining_cooldown' => $remaining,
            ];
        }

        // 2. Check Rate Limit (max 5 requests per 10 minutes)
        $rateKey = $this->getRateLimitKey($formContext, $normalizedPhone, $clientIp);
        $sendCount = (int) Cache::get($rateKey, 0);
        if ($sendCount >= self::MAX_SEND_PER_WINDOW) {
            return [
                'success' => false,
                'message' => 'Terlalu banyak permintaan OTP. Silakan tunggu beberapa saat lagi sebelum mencoba kembali.',
            ];
        }

        // 3. Invalidate any existing OTP for this context/phone
        $this->invalidateOtp($formContext, $normalizedPhone);

        // 4. Generate new 4-digit numeric OTP
        $otp = $this->generateOtp();
        $hashedOtp = $this->hashOtp($otp);

        // 5. Send via Kouventa WhatsApp API
        $userName = trim($name) !== '' ? trim($name) : 'Customer';
        $sendResult = $this->kouventa->sendOtp($normalizedPhone, $otp, $userName);

        $attemptNumber = $sendCount + 1;
        $logData = [
            'phone_number' => $normalizedPhone,
            'user_name' => $userName,
            'attempt_count' => $attemptNumber,
            'ip_address' => $clientIp,
            'form_page_url' => $pageUrl,
            'api_response' => $sendResult['raw_response'] ?? null,
        ];

        if (! $sendResult['success']) {
            $this->logActivity('otp_send_failed', $logData);

            return [
                'success' => false,
                'message' => $sendResult['message'],
            ];
        }

        $this->logActivity('otp_sent', $logData);

        // 6. Store HASHED OTP in Cache (TTL 5 minutes)
        $otpDataKey = $this->getOtpDataKey($formContext, $normalizedPhone);
        Cache::put($otpDataKey, [
            'hashed_otp' => $hashedOtp,
            'verify_attempts' => 0,
            'phone' => $normalizedPhone,
            'user_name' => $userName,
            'created_at' => time(),
        ], now()->addSeconds(self::OTP_TTL_SECONDS));

        // 7. Set cooldown (60 seconds)
        Cache::put($cooldownKey, time() + self::RESEND_COOLDOWN_SECONDS, now()->addSeconds(self::RESEND_COOLDOWN_SECONDS));

        // 8. Increment rate limit counter
        Cache::put($rateKey, $attemptNumber, now()->addSeconds(self::SEND_WINDOW_SECONDS));

        // NEVER return $otp in the response
        return [
            'success' => true,
            'message' => 'Kode verifikasi telah dikirim ke nomor WhatsApp Anda.',
            'cooldown' => self::RESEND_COOLDOWN_SECONDS,
        ];
    }

    /**
     * Verify submitted OTP against stored hash.
     *
     * @return array{success: bool, message: string, attempts_left?: int}
     */
    public function verifyOtp(
        string $rawPhone,
        string $otp,
        string $formContext = 'free-trial',
        ?string $clientIp = null,
        ?string $pageUrl = null
    ): array {
        $normalizedPhone = KouventaService::normalizePhone($rawPhone);
        if (! $normalizedPhone) {
            return [
                'success' => false,
                'message' => 'Format nomor WhatsApp tidak valid.',
            ];
        }

        $cleanOtp = trim($otp);
        if (strlen($cleanOtp) !== 4 || ! ctype_digit($cleanOtp)) {
            return [
                'success' => false,
                'message' => 'Kode OTP harus berupa 4 digit angka.',
            ];
        }

        $otpDataKey = $this->getOtpDataKey($formContext, $normalizedPhone);
        $data = Cache::get($otpDataKey);

        $logData = [
            'phone_number' => $normalizedPhone,
            'user_name' => $data['user_name'] ?? '',
            'attempt_count' => (int) ($data['verify_attempts'] ?? 0) + 1,
            'ip_address' => $clientIp,
            'form_page_url' => $pageUrl,
        ];

        if (! $data || empty($data['hashed_otp'])) {
            $this->logActivity('otp_expired', $logData);

            return [
                'success' => false,
                'message' => 'Kode OTP telah kedaluwarsa atau belum diminta. Silakan minta kode baru.',
            ];
        }

        $currentAttempts = (int) ($data['verify_attempts'] ?? 0) + 1;
        $data['verify_attempts'] = $currentAttempts;
        $logData['attempt_count'] = $currentAttempts;

        if ($currentAttempts > self::MAX_VERIFY_ATTEMPTS) {
            // Exceeded max attempts: invalidate OTP completely
            Cache::forget($otpDataKey);
            $this->logActivity('otp_failed', $logData);

            return [
                'success' => false,
                'message' => 'Batas percobaan verifikasi telah habis. Silakan minta kode OTP baru.',
            ];
        }

        // Compare hashed OTP securely
        $submittedHash = $this->hashOtp($cleanOtp);
        if (! hash_equals((string) $data['hashed_otp'], $submittedHash)) {
            Cache::put($otpDataKey, $data, now()->addSeconds(self::OTP_TTL_SECONDS));
            $this->logActivity('otp_failed', $logData);

            $attemptsLeft = self::MAX_VERIFY_ATTEMPTS - $currentAttempts;

            return [
                'success' => false,
                'message' => "Kode OTP salah. Sisa percobaan: {$attemptsLeft}.",
                'attempts_left' => $attemptsLeft,
            ];
        }

        // OTP is correct! Invalidate OTP so it can only be used ONCE (single-use)
        Cache::forget($otpDataKey);
        $this->logActivity('otp_verified', $logData);

        // Mark phone as verified for this context (TTL 15 minutes)
        $verifiedKey = $this->getVerifiedKey($formContext, $normalizedPhone);
        Cache::put($verifiedKey, [
            'phone' => $normalizedPhone,
            'verified_at' => time(),
        ], now()->addSeconds(self::VERIFIED_STATUS_TTL_SECONDS));

        // Also record in session
        session(["otp_verified_{$formContext}" => $normalizedPhone]);

        return [
            'success' => true,
            'message' => 'Nomor WhatsApp berhasil diverifikasi.',
        ];
    }

    /**
     * Check if a phone number is currently verified for the given form context.
     */
    public function isVerified(string $rawPhone, string $formContext = 'free-trial'): bool
    {
        $normalizedPhone = KouventaService::normalizePhone($rawPhone);
        if (! $normalizedPhone) {
            return false;
        }

        // Check cache verified key
        $verifiedKey = $this->getVerifiedKey($formContext, $normalizedPhone);
        $verifiedData = Cache::get($verifiedKey);

        if (! $verifiedData || ($verifiedData['phone'] ?? null) !== $normalizedPhone) {
            return false;
        }

        // If session exists and has a verified phone, it must match
        $sessionPhone = session("otp_verified_{$formContext}");
        if ($sessionPhone && $sessionPhone !== $normalizedPhone) {
            return false;
        }

        return true;
    }

    /**
     * Clear verified status (called after form is successfully processed or when user changes phone number).
     */
    public function clearVerification(string $rawPhone, string $formContext = 'free-trial'): void
    {
        $normalizedPhone = KouventaService::normalizePhone($rawPhone);
        if ($normalizedPhone) {
            $verifiedKey = $this->getVerifiedKey($formContext, $normalizedPhone);
            Cache::forget($verifiedKey);
            $this->invalidateOtp($formContext, $normalizedPhone);
        }

        session()->forget("otp_verified_{$formContext}");
    }

    /**
     * Invalidate any pending OTP for this context and phone.
     */
    public function invalidateOtp(string $formContext, string $normalizedPhone): void
    {
        $otpDataKey = $this->getOtpDataKey($formContext, $normalizedPhone);
        Cache::forget($otpDataKey);
    }

    /**
     * Log OTP activity mimicking WordPress plugin event logging.
     *
     * @param string $eventType One of: otp_sent, otp_send_failed, otp_verified, otp_failed, otp_expired, invalid_phone
     */
    public function logActivity(string $eventType, array $data = []): void
    {
        $logPayload = [
            'event_type' => $eventType,
            'phone_number' => $data['phone_number'] ?? '',
            'user_name' => $data['user_name'] ?? '',
            'attempt_count' => $data['attempt_count'] ?? 1,
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'form_page_url' => $data['form_page_url'] ?? request()->headers->get('referer', ''),
            'api_response' => $data['api_response'] ?? null,
            'created_at' => now()->toIso8601String(),
        ];

        if (in_array($eventType, ['otp_send_failed', 'otp_failed', 'invalid_phone'], true)) {
            Log::warning("WhatsApp OTP Event: {$eventType}", $logPayload);
        } else {
            Log::info("WhatsApp OTP Event: {$eventType}", $logPayload);
        }
    }

    protected function getOtpDataKey(string $context, string $phone): string
    {
        return "otp_data_{$context}_{$phone}";
    }

    protected function getCooldownKey(string $context, string $phone): string
    {
        return "otp_cooldown_{$context}_{$phone}";
    }

    protected function getRateLimitKey(string $context, string $phone, ?string $clientIp): string
    {
        $ip = $clientIp ? md5($clientIp) : 'global';
        return "otp_rate_{$context}_{$phone}_{$ip}";
    }

    protected function getVerifiedKey(string $context, string $phone): string
    {
        return "otp_verified_{$context}_{$phone}";
    }
}
