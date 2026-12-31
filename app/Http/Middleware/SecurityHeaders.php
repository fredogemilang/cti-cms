<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Defensive HTTP response headers applied to every web response.
 *
 * The defaults are intentionally permissive enough to not break existing inline
 * Alpine.js / Livewire usage (no strict CSP). Tighten via the `security.csp`
 * setting once you've audited inline scripts.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        // Always-on defensive headers (including binary / streamed downloads)
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('X-XSS-Protection', '0'); // CSP is the modern replacement
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        // Feature/permissions policy — disable surfaces we don't use
        $headers->set('Permissions-Policy', implode(', ', [
            'camera=()',
            'microphone=()',
            'geolocation=()',
            'payment=()',
            'usb=()',
            'magnetometer=()',
            'gyroscope=()',
            'accelerometer=()',
        ]));

        // HSTS — only when we're actually on HTTPS and not local
        if ($request->secure() && app()->environment('production', 'staging')) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $trimmedPath = trim($request->path(), '/');
        $isAdminPath = false;
        foreach (array_unique(array_filter([
            trim((string) config('admin.path', 'admin'), '/'),
            trim((string) config('cms.path', 'ctrlpanel'), '/'),
        ])) as $adminPath) {
            if ($trimmedPath === $adminPath || str_starts_with($trimmedPath, $adminPath.'/')) {
                $isAdminPath = true;
                break;
            }
        }

        if ($isAdminPath) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        // Skip HTML Cache-Control and CSP on file downloads / streamed responses
        if ($response instanceof BinaryFileResponse
            || $response instanceof StreamedResponse) {
            return $response;
        }

        // HTML caching: public pages allow bfcache + revalidation (`no-cache`);
        // admin responses must never be stored (`no-store`).
        if ($isAdminPath) {
            $headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
            $headers->set('Pragma', 'no-cache');
        } else {
            $headers->set('Cache-Control', 'no-cache');
        }

        // Conservative CSP — allow self + inline (Alpine/Livewire need 'unsafe-inline'),
        // plus the fonts.googleapis CDN that the admin layout uses, plus storage img.
        // Disabled by default; opt-in via env to avoid breaking existing themes.
        if (config('security.csp_enabled', false)) {
            $headers->set('Content-Security-Policy', $this->buildCsp());
        }

        return $response;
    }

    protected function buildCsp(): string
    {
        $custom = trim((string) config('security.csp_policy', ''));
        if ($custom !== '') {
            return $custom;
        }

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdn.quilljs.com https://www.googletagmanager.com https://www.google-analytics.com https://www.google.com https://www.gstatic.com https://challenges.cloudflare.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdn.quilljs.com",
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob: https:",
            "frame-src 'self' https://www.youtube-nocookie.com https://www.youtube.com https://maps.google.com https://www.google.com https://challenges.cloudflare.com",
            "connect-src 'self' https://www.google-analytics.com https://analytics.google.com https://region1.google-analytics.com https://stats.g.doubleclick.net https://www.google.com https://challenges.cloudflare.com",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
    }
}
