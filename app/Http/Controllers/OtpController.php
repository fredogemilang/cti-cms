<?php

namespace App\Http\Controllers;

use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Send OTP via WhatsApp.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'name' => ['nullable', 'string', 'max:255'],
            'form_context' => ['nullable', 'string', 'max:50'],
        ]);

        $phone = (string) $request->input('phone');
        $name = (string) ($request->input('name') ?: 'Customer');
        $context = (string) $request->input('form_context', 'free-trial');
        $ip = $request->ip();
        $pageUrl = $request->headers->get('referer');

        $result = $this->otpService->sendOtp($phone, $context, $name, $ip, $pageUrl);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'remaining_cooldown' => $result['remaining_cooldown'] ?? null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'cooldown' => $result['cooldown'] ?? OtpService::RESEND_COOLDOWN_SECONDS,
        ]);
    }

    /**
     * Verify received OTP.
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'otp' => ['required', 'string', 'size:4'],
            'form_context' => ['nullable', 'string', 'max:50'],
        ]);

        $phone = (string) $request->input('phone');
        $otp = (string) $request->input('otp');
        $context = (string) $request->input('form_context', 'free-trial');
        $ip = $request->ip();
        $pageUrl = $request->headers->get('referer');

        $result = $this->otpService->verifyOtp($phone, $otp, $context, $ip, $pageUrl);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'attempts_left' => $result['attempts_left'] ?? null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
        ]);
    }

    /**
     * Invalidate verification status (e.g. if phone number is edited in frontend).
     */
    public function reset(Request $request): JsonResponse
    {
        $phone = (string) $request->input('phone', '');
        $context = (string) $request->input('form_context', 'free-trial');

        $this->otpService->clearVerification($phone, $context);

        return response()->json([
            'success' => true,
            'message' => 'Status verifikasi telah direset.',
        ]);
    }
}
