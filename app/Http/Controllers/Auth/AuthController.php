<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LoginThrottle;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        protected LoginThrottle $throttle,
        protected TwoFactorService $tfa,
    ) {}

    /**
     * Precomputed bcrypt hash used for constant-time dummy verification when user is not found.
     */
    protected const DUMMY_PASSWORD_HASH = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($this->throttle->tooManyAttempts($request)) {
            $wait = $this->throttle->availableIn($request);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$wait} detik.",
            ]);
        }

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->locked_until) {
            if ($user->locked_until->isFuture()) {
                throw ValidationException::withMessages([
                    'email' => 'Akun terkunci sementara karena terlalu banyak login gagal. Coba lagi nanti.',
                ]);
            }

            // Lockout window has already expired — reset counter before evaluating new attempt
            $user->failed_login_attempts = 0;
            $user->locked_until = null;
            $user->save();
        }

        if (! $user) {
            Hash::check($credentials['password'], self::DUMMY_PASSWORD_HASH);
            $this->throttle->hit($request);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            $this->throttle->hit($request);
            $user->failed_login_attempts = ($user->failed_login_attempts ?? 0) + 1;
            $hardLockAfter = (int) setting('auth_login_lockout_after', 10);
            if ($user->failed_login_attempts >= $hardLockAfter) {
                $user->locked_until = now()->addMinutes((int) setting('auth_login_lockout_minutes', 30));
                activity()->log('auth.lockout', $user, "Account locked: {$user->email}");
            }
            $user->save();

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        if (! ($user->is_active ?? true)) {
            throw ValidationException::withMessages([
                'email' => 'Akun Anda dinonaktifkan.',
            ]);
        }

        $remember = $request->boolean('remember');

        // 2FA enforcement: if user has 2FA enabled OR their role forces it,
        // route through the challenge step instead of completing login here.
        $needsTwoFactor = $this->tfa->isEnabled($user);
        $enforceSetup = ! $needsTwoFactor && $this->tfa->isEnforcedFor($user);

        if ($needsTwoFactor) {
            $this->throttle->clear($request);
            $request->session()->put('2fa.user_id', $user->id);
            $request->session()->put('2fa.remember', $remember);
            $request->session()->put('2fa.expires_at', now()->addMinutes(5)->timestamp);
            $request->session()->put('2fa.attempts', 0);

            return redirect()->route('two-factor.challenge');
        }

        $this->throttle->clear($request);
        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        if (config('security.single_session_enabled', true)) {
            $user->setRememberToken(Str::random(60));
        }
        $user->save();

        Auth::login($user, $remember);
        $request->session()->regenerate();
        self::establishSingleSession($request, $user);

        if ($enforceSetup) {
            return redirect()->route('admin.profile.index')
                ->with('warning', 'Anda diwajibkan mengaktifkan Two-Factor Authentication.');
        }

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }

    public static function establishSingleSession(Request $request, User $user): void
    {
        if (! config('security.single_session_enabled', true)) {
            return;
        }

        $token = Str::random(40);
        $request->session()->put('auth.single_session_token', $token);
        Cache::forever("auth:active_session:{$user->id}", $token);

        if (config('session.driver') === 'database') {
            try {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            } catch (\Throwable) {
                // Safely ignore when sessions table is absent in custom test setups
            }
        }
    }

    public function logout(Request $request)
    {
        $user = $request->user() ?? Auth::user();
        if ($user && $request->hasSession()) {
            $currentToken = $request->session()->get('auth.single_session_token');
            $activeToken = Cache::get("auth:active_session:{$user->id}");
            if (is_string($currentToken) && $currentToken !== '' && $currentToken === $activeToken) {
                Cache::forget("auth:active_session:{$user->id}");
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        cookie()->queue(cookie()->forget('cms_logged_in'));

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
