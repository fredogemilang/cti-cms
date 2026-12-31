<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    public function __construct(protected TwoFactorService $tfa) {}

    protected function clearPendingTwoFactorSession(Request $request): void
    {
        $request->session()->forget([
            '2fa.user_id',
            '2fa.remember',
            '2fa.expires_at',
            '2fa.attempts',
        ]);
    }

    public function showChallenge(Request $request)
    {
        if (! $request->session()->has('2fa.user_id')) {
            return redirect()->route('login');
        }

        $expiresAt = $request->session()->get('2fa.expires_at');
        if ($expiresAt !== null && now()->timestamp > (int) $expiresAt) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi verifikasi 2FA telah berakhir. Silakan login kembali.']);
        }

        return view('auth.two-factor');
    }

    public function verify(Request $request)
    {
        $userId = $request->session()->get('2fa.user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $expiresAt = $request->session()->get('2fa.expires_at');
        if ($expiresAt !== null && now()->timestamp > (int) $expiresAt) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi verifikasi 2FA telah berakhir. Silakan login kembali.']);
        }

        $attempts = (int) $request->session()->get('2fa.attempts', 0);
        if ($attempts >= 5) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Terlalu banyak percobaan 2FA gagal. Silakan login kembali.']);
        }

        $user = User::find($userId);
        if (! $user || ! ($user->is_active ?? true)) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }

        $ipKey = '2fa|'.$user->id.'|'.$request->ip();
        $userKey = '2fa:user:'.$user->id;
        if (RateLimiter::tooManyAttempts($ipKey, 5) || RateLimiter::tooManyAttempts($userKey, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Terlalu banyak percobaan. Coba lagi nanti.',
            ]);
        }

        $code = (string) $request->input('code');
        $secret = $this->tfa->decryptedSecret($user);

        $ok = false;
        if ($secret && $this->tfa->verify($secret, $code, 1, $user)) {
            $ok = true;
        } elseif ($this->tfa->consumeRecoveryCode($user, $code)) {
            $ok = true;
            activity()->log('auth.2fa.recovery_used', $user, "Recovery code used by {$user->email}");
        }

        if (! $ok) {
            RateLimiter::hit($ipKey, 15 * 60);
            RateLimiter::hit($userKey, 15 * 60);
            $attempts++;
            $request->session()->put('2fa.attempts', $attempts);

            if ($attempts >= 5) {
                $this->clearPendingTwoFactorSession($request);

                return redirect()->route('login')
                    ->withErrors(['email' => 'Terlalu banyak percobaan 2FA gagal. Silakan login kembali.']);
            }

            throw ValidationException::withMessages(['code' => 'Kode 2FA tidak valid.']);
        }

        RateLimiter::clear($ipKey);
        RateLimiter::clear($userKey);
        $remember = (bool) $request->session()->get('2fa.remember', false);
        $this->clearPendingTwoFactorSession($request);

        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        if (config('security.single_session_enabled', true)) {
            $user->setRememberToken(Str::random(60));
        }
        $user->save();

        Auth::login($user, $remember);
        $request->session()->regenerate();
        AuthController::establishSingleSession($request, $user);

        return redirect()->intended(route('admin.dashboard'));
    }
}
