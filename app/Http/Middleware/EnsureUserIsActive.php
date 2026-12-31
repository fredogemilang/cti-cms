<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user() ?? Auth::user();

        if ($user && ! ($user->is_active ?? true)) {
            Auth::logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            cookie()->queue(cookie()->forget('cms_logged_in'));

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Account is deactivated.'], 403);
            }

            return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        if ($user && config('security.single_session_enabled', true) && $request->hasSession()) {
            $sessionToken = $request->session()->get('auth.single_session_token');
            $activeToken = Cache::get("auth:active_session:{$user->id}");

            if (is_string($activeToken) && $activeToken !== '' && $sessionToken !== $activeToken) {
                if (method_exists(Auth::guard(), 'logoutCurrentDevice')) {
                    Auth::guard()->logoutCurrentDevice();
                } else {
                    Auth::logout();
                }
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                cookie()->queue(cookie()->forget('cms_logged_in'));

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'Session terminated due to a newer login on another device.'], 401);
                }

                return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir karena akun digunakan login pada perangkat atau peramban lain.');
            }
        }

        return $next($request);
    }
}
