<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use App\Services\LoginThrottle;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const DUMMY_BCRYPT_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    public function __construct(
        protected LoginThrottle $throttle,
        protected TwoFactorService $tfa,
    ) {}

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
            // Optional 2FA code submitted together with credentials. Either
            // a 6-digit TOTP or a recovery code (lowercase alnum + dashes).
            'two_factor_code' => ['nullable', 'string', 'max:64'],
        ]);

        if ($this->throttle->tooManyAttempts($request)) {
            throw ValidationException::withMessages([
                'email' => 'Too many attempts. Wait '.$this->throttle->availableIn($request).'s.',
            ]);
        }

        $emailKey = 'api-login-email|'.Str::lower($data['email']);
        $emailMaxAttempts = max($this->throttle->maxAttempts(), (int) setting('auth_login_lockout_after', 10));
        if (RateLimiter::tooManyAttempts($emailKey, $emailMaxAttempts)) {
            throw ValidationException::withMessages([
                'email' => 'Too many attempts. Wait '.RateLimiter::availableIn($emailKey).'s.',
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        if ($user && $user->locked_until) {
            if ($user->locked_until->isFuture()) {
                throw ValidationException::withMessages([
                    'email' => 'Account temporarily locked due to too many failed login attempts. Try again later.',
                ]);
            }

            // Lockout window has elapsed — reset counter before evaluating attempt
            $user->failed_login_attempts = 0;
            $user->locked_until = null;
            $user->save();
        }

        $decaySeconds = $this->throttle->decayMinutes() * 60;
        $recordFailure = function () use ($request, $emailKey, $decaySeconds, $user): void {
            $this->throttle->hit($request);
            RateLimiter::hit($emailKey, $decaySeconds);

            if ($user) {
                $user->failed_login_attempts = ($user->failed_login_attempts ?? 0) + 1;
                $hardLockAfter = max(1, (int) setting('auth_login_lockout_after', 10));
                if ($user->failed_login_attempts >= $hardLockAfter) {
                    $user->locked_until = now()->addMinutes(max(1, (int) setting('auth_login_lockout_minutes', 30)));
                    activity()->log('auth.lockout', $user, "Account locked: {$user->email}");
                }
                $user->save();
            }
        };

        $passwordValid = $user
            ? Hash::check($data['password'], $user->password)
            : (Hash::check($data['password'], self::DUMMY_BCRYPT_HASH) && false);

        if (! $user || ! $passwordValid) {
            $recordFailure();
            throw ValidationException::withMessages(['email' => 'Invalid credentials.']);
        }

        if (! ($user->is_active ?? true)) {
            $recordFailure();
            throw ValidationException::withMessages(['email' => 'Account disabled.']);
        }

        // 2FA gate: honor the same policy as the web login. If the user has 2FA
        // enabled OR their role enforces it, require a valid TOTP / recovery
        // code in the same request — never issue a token from password alone.
        $hasTwoFactor = $this->tfa->isEnabled($user);
        $enforced = ! $hasTwoFactor && $this->tfa->isEnforcedFor($user);

        if ($enforced) {
            $recordFailure();
            throw ValidationException::withMessages([
                'email' => 'Two-factor authentication is required for this account. Enable it in the web admin before requesting an API token.',
            ]);
        }

        if ($hasTwoFactor) {
            $code = trim((string) ($data['two_factor_code'] ?? ''));
            if ($code === '') {
                $recordFailure();
                throw ValidationException::withMessages([
                    'two_factor_code' => 'Two-factor code required.',
                ]);
            }

            $secret = $this->tfa->decryptedSecret($user);
            $ok = ($secret && $this->tfa->verify($secret, $code))
                || $this->tfa->consumeRecoveryCode($user, $code);

            if (! $ok) {
                $recordFailure();
                throw ValidationException::withMessages([
                    'two_factor_code' => 'Invalid two-factor code.',
                ]);
            }
        }

        if (! $user->isSuperAdmin() && ! $user->hasPermission('api-tokens.create')) {
            return response()->json([
                'error' => 'Forbidden. Missing required permission to create API tokens.',
            ], 403);
        }

        $this->throttle->clear($request);
        RateLimiter::clear($emailKey);

        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->last_login_at = now();
        $user->save();

        $abilities = $user->isSuperAdmin() ? ['*'] : ['admin'];

        $result = ApiToken::generateFor(
            $user,
            $data['device_name'] ?? 'API client',
            $abilities,
            [],
            (int) setting('api_default_rate_limit', 60),
            now()->addDays(30),
        );

        return response()->json([
            'token' => $result['plaintext'],
            'expires_at' => $result['model']->expires_at?->toAtomString(),
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->attributes->get('api_token');
        if ($token instanceof ApiToken) {
            $token->delete();
        }

        return response()->json(['ok' => true]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        if (! $user || ! ($user->is_active ?? true)) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => method_exists($user, 'roles') ? $user->roles->pluck('slug') : [],
        ]);
    }
}
