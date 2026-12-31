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
        // admin responses and explicit `no-store` endpoints must never be stored.
        $existingCacheControl = strtolower((string) $headers->get('Cache-Control', ''));
        if ($isAdminPath) {
            $headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
            $headers->set('Pragma', 'no-cache');
        } elseif (! str_contains($existingCacheControl, 'no-store')) {
            $headers->set('Cache-Control', 'no-cache');
        }

        // Conservative CSP — allow self + inline (Alpine/Livewire need 'unsafe-inline'),
        // plus Google Fonts; admin-only CDNs (jsDelivr/Quill) are restricted to admin paths.
        // Do not overwrite if a controller already set a stricter per-response CSP.
        if (config('security.csp_enabled', false) && ! $headers->has('Content-Security-Policy')) {
            $headers->set('Content-Security-Policy', $this->buildCsp($isAdminPath));
        }

        return $response;
    }

    protected function buildCsp(bool $isAdminPath = false): string
    {
        $custom = trim((string) config('security.csp_policy', ''));
        if ($custom !== '') {
            return $custom;
        }

        $scriptSrc = $isAdminPath
            ? "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdn.quilljs.com https://www.googletagmanager.com https://www.google-analytics.com https://www.google.com https://www.gstatic.com https://challenges.cloudflare.com"
            : "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com https://www.google-analytics.com https://www.google.com https://www.gstatic.com https://challenges.cloudflare.com";

        $styleSrc = $isAdminPath
            ? "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdn.quilljs.com"
            : "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com";

        return implode('; ', [
            "default-src 'self'",
            $scriptSrc,
            $styleSrc,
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
