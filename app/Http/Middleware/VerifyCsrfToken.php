<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

class VerifyCsrfToken extends PreventRequestForgery
{
    /**
     * Determine if the XSRF-TOKEN cookie should be added to the response.
     */
    public function shouldAddXsrfTokenCookie(): bool
    {
        if (! config('security.xsrf_cookie_enabled', true)) {
            return false;
        }

        return parent::shouldAddXsrfTokenCookie();
    }
}
