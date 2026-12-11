<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Plugins\WhatsappVerifier\Http\Controllers\WhatsappOtpController;

Route::middleware(['web'])
    ->withoutMiddleware([
        PreventRequestForgery::class,
        ValidateCsrfToken::class,
        VerifyCsrfToken::class,
    ])
    ->prefix('api/plugins/whatsapp-verifier')
    ->group(function () {
        Route::post('/send-otp', [WhatsappOtpController::class, 'sendOtp'])->name('plugins.whatsapp-verifier.send-otp');
        Route::post('/verify-otp', [WhatsappOtpController::class, 'verifyOtp'])->name('plugins.whatsapp-verifier.verify-otp');
    });
