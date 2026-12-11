<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Services\OtpService;
use Illuminate\Http\Request;

class FormSubmissionController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Check if a form slug enforces WhatsApp OTP verification.
     */
    protected function requiresOtp(string $slug): bool
    {
        return in_array($slug, ['free-trial', 'home-contact'], true);
    }

    /**
     * Display the form.
     */
    public function show($slug)
    {
        $form = Form::where('slug', $slug)
            ->where('is_active', true)
            ->with('fields')
            ->firstOrFail();

        return view('forms.show', compact('form'));
    }

    /**
     * Handle form submission.
     */
    public function submit(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)
            ->where('is_active', true)
            ->with('fields')
            ->firstOrFail();

        // Enforce WhatsApp OTP verification if required for this form
        if ($this->requiresOtp($slug)) {
            $phone = (string) ($request->input('whatsapp') ?? $request->input('phone') ?? '');
            $sessionId = $request->session()->getId();

            if (! $this->otpService->isVerified($phone, $slug, $sessionId)) {
                $errorMsg = app()->getLocale() === 'id'
                    ? 'Nomor WhatsApp belum diverifikasi atau kode OTP tidak valid.'
                    : 'WhatsApp number is not verified or the OTP code is invalid.';

                return back()
                    ->withErrors(['whatsapp' => $errorMsg])
                    ->withInput();
            }
        }

        // Process the submission (validation + entry creation + notifications)
        $result = $form->processSubmission($request->all(), $request);

        if (! $result['success']) {
            return back()
                ->withErrors($result['errors'])
                ->withInput();
        }

        // Clear OTP verified status once inquiry has been processed successfully
        if ($this->requiresOtp($slug)) {
            $phone = (string) ($request->input('whatsapp') ?? $request->input('phone') ?? '');
            $this->otpService->clearVerification($phone, $slug, $request->session()->getId());
        }

        // Notifications are dispatched inside processSubmission() via FormNotificationService.

        // Handle confirmation based on type
        $confirmations = $form->confirmations ?? [];
        $confirmationType = $confirmations['type'] ?? 'message';
        $successMessage = $form->getConfirmationMessage();

        switch ($confirmationType) {
            case 'redirect':
                $redirectUrl = $form->getConfirmationRedirectUrl();

                // Only allow internal redirects to prevent open redirect attacks
                $parsed = parse_url($redirectUrl);
                $isInternal = empty($parsed['host']) || $parsed['host'] === request()->getHost();
                if (! $isInternal) {
                    $redirectUrl = url('/');
                }

                return redirect($redirectUrl)->with('success', $successMessage);

            case 'success_page':
                // Redirect to form's dedicated success page
                return redirect()->route('forms.success', $slug)
                    ->with('form_success_message', $successMessage);

            case 'message':
            default:
                return back()->with('success', $successMessage);
        }
    }

    /**
     * Display the form success page.
     */
    public function success($slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();

        $title = 'Thank You!';
        $message = $form->getConfirmationMessage();

        return view('forms.success', compact('form', 'message', 'title'));
    }

    /**
     * AJAX submission handler.
     */
    public function submitAjax(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)
            ->where('is_active', true)
            ->with('fields')
            ->firstOrFail();

        // Enforce WhatsApp OTP verification if required for this form
        if ($this->requiresOtp($slug)) {
            $phone = (string) ($request->input('whatsapp') ?? $request->input('phone') ?? '');
            $sessionId = $request->session()->getId();

            if (! $this->otpService->isVerified($phone, $slug, $sessionId)) {
                $errorMsg = app()->getLocale() === 'id'
                    ? 'Nomor WhatsApp belum diverifikasi atau kode OTP tidak valid.'
                    : 'WhatsApp number is not verified or the OTP code is invalid.';

                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                    'errors' => ['whatsapp' => $errorMsg],
                ], 422);
            }
        }

        // Process the submission (validation + entry creation + notifications)
        $result = $form->processSubmission($request->all(), $request);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'errors' => $result['errors'],
            ], 422);
        }

        // Clear OTP verified status once inquiry has been processed successfully
        if ($this->requiresOtp($slug)) {
            $phone = (string) ($request->input('whatsapp') ?? $request->input('phone') ?? '');
            $this->otpService->clearVerification($phone, $slug, $request->session()->getId());
        }

        $confirmations = $form->confirmations ?? [];
        $successMessage = $form->getConfirmationMessage();

        return response()->json([
            'success' => true,
            'message' => $successMessage,
            'entry_id' => $result['entry']->id,
            'redirect_url' => ($confirmations['type'] ?? null) === 'redirect'
                ? $form->getConfirmationRedirectUrl()
                : null,
        ]);
    }
}
