<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only intercept safe methods — POST/PUT/etc shouldn't be redirected
        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        // Skip admin, API, and Livewire internal endpoints so admin UX isn't redirected
        $trimmedPath = trim($request->path(), '/');
        $protectedPrefixes = array_values(array_unique(array_filter([
            trim((string) config('admin.path', 'admin'), '/'),
            trim((string) config('cms.path', 'ctrlpanel'), '/'),
            'api',
            'livewire',
        ])));

        foreach ($protectedPrefixes as $prefix) {
            if ($trimmedPath === $prefix || str_starts_with($trimmedPath, $prefix.'/')) {
                return $next($request);
            }
        }

        $path = '/'.ltrim($request->path(), '/');

        $rule = Redirect::matchRequestPath($path);
        if (! $rule) {
            return $next($request);
        }

        $target = $rule->resolveTarget($path);
        if ($target === '' || preg_match('/^\s*(?:javascript|data|vbscript):/i', $target)) {
            return $next($request);
        }

        // Preserve query string unless target already has one
        if ($request->getQueryString() && ! str_contains($target, '?')) {
            $target .= '?'.$request->getQueryString();
        }

        // Update counter in a non-blocking way — failure should never break the redirect
        try {
            $rule->recordHit();
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->away($target, $rule->status_code);
    }
}
