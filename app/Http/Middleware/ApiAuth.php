<?php

namespace App\Http\Middleware;

use App\Mcp\Guards\McpAbilityGuard;
use App\Models\ApiToken;
use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    /**
     * Resolve `Authorization: Bearer <token>` into an authenticated API token
     * (binds the owner onto $request->user() and Auth::setUser()) and enforce
     * active-owner check, per-token rate limit, IP allowlist, and optional
     * ability requirement (passed via route arg).
     */
    public function handle(Request $request, Closure $next, ?string $ability = null): Response
    {
        $bearer = $request->bearerToken();
        if (! $bearer) {
            $existingUser = $request->user();
            if ($existingUser) {
                if (! ($existingUser->is_active ?? true)) {
                    return $this->unauthorized('Invalid or inactive token owner.');
                }

                if ($existingUser instanceof Authenticatable) {
                    Auth::setUser($existingUser);
                }

                return $this->withSecurityHeaders($next($request));
            }

            return $this->unauthorized('Missing bearer token.');
        }

        // Tokens are stored as "prefix.plaintext". Hash the plaintext portion only.
        $plaintext = str_contains($bearer, '.') ? substr($bearer, strpos($bearer, '.') + 1) : $bearer;
        $hash = hash('sha256', $plaintext);

        /** @var ApiToken|null $token */
        $token = ApiToken::where('token_hash', $hash)->first();
        if (! $token || $token->isExpired()) {
            return $this->unauthorized('Invalid or expired token.');
        }

        $owner = $token->tokenable;
        if (! $owner || ! ($owner->is_active ?? true)) {
            return $this->unauthorized('Invalid or inactive token owner.');
        }

        if ($ability && ! $this->hasAbility($token, $ability)) {
            return $this->forbidden("Token missing required ability: {$ability}");
        }

        $ips = $token->allowed_ips ?? [];
        if (! empty($ips) && ! in_array($request->ip(), $ips, true)) {
            return $this->forbidden('Source IP not allowed for this token.');
        }

        $rateKey = "api-token:{$token->id}";
        $limit = max(1, (int) $token->rate_limit_per_minute);
        if (RateLimiter::tooManyAttempts($rateKey, $limit)) {
            return response()->json(['error' => 'Rate limit exceeded'], 429, [
                'Retry-After' => RateLimiter::availableIn($rateKey),
            ]);
        }
        RateLimiter::hit($rateKey, 60);

        // Bind owner to both Request and Auth guard so $request->user(), auth()->user(),
        // auth()->id(), Gates, and permission:* middleware behave identically.
        $request->setUserResolver(fn () => $owner);
        if ($owner instanceof Authenticatable) {
            Auth::setUser($owner);
        }
        $request->attributes->set('api_token', $token);

        $token->last_used_at = now();
        $token->saveQuietly();

        return $this->withSecurityHeaders($next($request));
    }

    protected function hasAbility(ApiToken $token, string $ability): bool
    {
        if ($ability === 'admin') {
            return $token->hasAbility('admin') || $token->hasAbility('rest.admin');
        }

        if (str_starts_with($ability, 'mcp.')) {
            return McpAbilityGuard::tokenAndOwnerAllow($token, $ability);
        }

        return $token->hasAbility($ability);
    }

    protected function withSecurityHeaders(Response $response): Response
    {
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    protected function unauthorized(string $msg): Response
    {
        return response()->json(['error' => $msg], 401);
    }

    protected function forbidden(string $msg): Response
    {
        return response()->json(['error' => $msg], 403);
    }
}
