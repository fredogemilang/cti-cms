<?php

namespace App\Http\Middleware;

use App\Models\NotFoundLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class Log404
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log actual 404 responses on GET/HEAD requests
        if ($response->getStatusCode() !== 404) {
            return $response;
        }

        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $response;
        }

        // Skip admin panel, Livewire, and API paths — those 404s are dev-related, not content issues
        $path = trim($request->path(), '/');
        $adminPrefixes = array_values(array_unique(array_filter([
            trim((string) config('admin.path', 'ctrlpanel'), '/'),
            trim((string) config('cms.path', 'ctrlpanel'), '/'),
        ])));
        foreach ($adminPrefixes as $adminPrefix) {
            if ($path === $adminPrefix || str_starts_with($path, $adminPrefix.'/')) {
                return $response;
            }
        }

        if ($path === 'api' || str_starts_with($path, 'api/')
            || $path === 'livewire' || str_starts_with($path, 'livewire/')
            || str_starts_with($path, '_debugbar')) {
            return $response;
        }

        // Per-IP rate limit (20/min) before writing 404 entries to DB
        $rateKey = 'log404:'.($request->ip() ?: 'unknown');
        if (RateLimiter::tooManyAttempts($rateKey, 20)) {
            return $response;
        }
        RateLimiter::hit($rateKey, 60);

        // Fire-and-forget: log the 404 hit after the response is sent
        // Using app terminating callback so it doesn't slow down the response
        app()->terminating(function () use ($request) {
            try {
                NotFoundLog::recordHit(
                    path: '/'.ltrim($request->path(), '/'),
                    fullUrl: $request->fullUrl(),
                    referrer: $request->header('referer'),
                    userAgent: $request->userAgent(),
                );
            } catch (\Throwable $e) {
                // Never let logging break the app
                report($e);
            }
        });

        return $response;
    }
}
