<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user() ?? auth()->user();

        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        if (! ($user->is_active ?? true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Account is deactivated.'], 403);
            }

            abort(403, 'Akun Anda telah dinonaktifkan.');
        }

        // Super admin bypass
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Check if user has any of the required roles
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['error' => 'Forbidden. Missing required role.'], 403);
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
