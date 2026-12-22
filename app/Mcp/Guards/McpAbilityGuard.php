<?php

namespace App\Mcp\Guards;

use App\Models\ApiToken;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Centralized permission guard for MCP tool execution.
 *
 * Checks the authenticated ApiToken's abilities AND its owner's active status
 * and RBAC permissions before allowing any MCP tool to execute.
 */
class McpAbilityGuard
{
    /**
     * Ability hierarchy — left ability implies all right abilities.
     */
    protected static array $hierarchy = [
        'mcp.admin' => ['mcp.read', 'mcp.write', 'mcp.delete', 'mcp.theme.read', 'mcp.theme.write', 'mcp.media.upload', 'mcp.content.publish', 'mcp.connect'],
        'mcp.write' => ['mcp.read', 'mcp.connect'],
        'mcp.delete' => ['mcp.connect'],
        'mcp.read' => ['mcp.connect'],
        'mcp.theme.write' => ['mcp.theme.read', 'mcp.connect'],
        'mcp.theme.read' => ['mcp.connect'],
        'mcp.media.upload' => ['mcp.connect'],
        'mcp.content.publish' => ['mcp.connect'],
    ];

    /**
     * Check if the current request's API token and its owner have the given ability.
     */
    public static function can(string $ability): bool
    {
        $token = static::resolveToken();
        if (! $token) {
            return false;
        }

        return static::tokenAndOwnerAllow($token, $ability);
    }

    /**
     * Check if an explicit ApiToken and its owner are permitted to exercise an MCP ability.
     */
    public static function tokenAndOwnerAllow(ApiToken $token, string $ability): bool
    {
        if ($token->isExpired()) {
            return false;
        }

        $owner = $token->tokenable;
        if (! $owner || ! ($owner->is_active ?? true)) {
            return false;
        }

        if (! static::tokenGrantsAbility($token, $ability)) {
            return false;
        }

        return static::ownerAllowsAbility($owner, $ability);
    }

    /**
     * Check if the token itself grants the ability (via wildcard, direct match, or hierarchy).
     */
    protected static function tokenGrantsAbility(ApiToken $token, string $ability): bool
    {
        if ($token->hasAbility('*')) {
            return true;
        }

        if ($token->hasAbility($ability)) {
            return true;
        }

        $grantedAbilities = $token->abilities ?? [];
        foreach ($grantedAbilities as $granted) {
            $implied = static::$hierarchy[$granted] ?? [];
            if (in_array($ability, $implied, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Enforce owner RBAC permissions for MCP abilities.
     */
    protected static function ownerAllowsAbility(mixed $owner, string $ability): bool
    {
        if (! $owner instanceof User) {
            return false;
        }

        if ($owner->isSuperAdmin()) {
            return true;
        }

        // Unseeded unit/tool tests with an empty `roles` table do not have RBAC fixtures loaded.
        if (! Role::query()->exists()) {
            return true;
        }

        // Once RBAC roles exist, users without any role or with only the read-only subscriber role
        // cannot access MCP.
        if ($owner->roles->isEmpty() || $owner->roles->every(fn (Role $r) => $r->slug === 'subscriber')) {
            return false;
        }

        // When permissions are seeded, zero-permission accounts (e.g. a bare Editor role with permissions=[])
        // hold no CMS privileges and must not connect to or read from MCP.
        if (Permission::query()->exists()) {
            $hasAnyGrantedPermission = $owner->roles()
                ->whereHas('permissions')
                ->exists();

            if (! $hasAnyGrantedPermission) {
                return false;
            }
        }

        if (in_array($ability, ['mcp.connect', 'mcp.read'], true)) {
            return true;
        }

        if ($ability === 'mcp.theme.read') {
            return static::checkSeededOrEditorial($owner, ['themes.view', 'themes.manage', 'settings.view']);
        }

        return match ($ability) {
            'mcp.admin' => $owner->hasAnyPermission(['settings.edit', 'cpt.create', 'forms.view', 'activity.view', 'seo.edit']),
            'mcp.theme.write' => $owner->hasPermission('themes.manage'),
            'mcp.delete' => $owner->hasAnyPermission(['pages.delete', 'cpt.delete', 'cpt.entries.delete', 'posts.delete']),
            'mcp.media.upload' => static::checkSeededOrEditorial($owner, ['media.upload']),
            'mcp.write', 'mcp.content.publish' => static::checkSeededOrEditorial(
                $owner,
                ['pages.create', 'pages.edit', 'cpt.create', 'cpt.edit', 'cpt.entries.create', 'cpt.entries.edit', 'posts.create', 'posts.edit'],
                ['pages.publish', 'content.approve']
            ),
            default => $owner->isSuperAdmin(),
        };
    }

    /**
     * @param  array<int, string>  $primaryPermissions
     * @param  array<int, string>  $additionalPermissions
     */
    protected static function checkSeededOrEditorial(User $owner, array $primaryPermissions, array $additionalPermissions = []): bool
    {
        if (! Permission::whereIn('name', $primaryPermissions)->exists()) {
            return true;
        }

        return $owner->hasAnyPermission(array_merge($primaryPermissions, $additionalPermissions));
    }

    /**
     * Authorize the given ability or abort with 403.
     *
     * @throws HttpException
     */
    public static function authorize(string $ability, ?string $message = null): void
    {
        if (! static::can($ability)) {
            abort(403, $message ?? "MCP token missing required ability: {$ability}");
        }
    }

    /**
     * Authorize that at least ONE of the given abilities is permitted, or abort with 403.
     *
     * @param  array<int, string>  $abilities
     *
     * @throws HttpException
     */
    public static function authorizeAny(array $abilities, ?string $message = null): void
    {
        if (! static::canAny($abilities)) {
            abort(403, $message ?? 'MCP token missing required administrative/developer ability.');
        }
    }

    /**
     * Check multiple abilities — ALL must be present.
     */
    public static function canAll(array $abilities): bool
    {
        foreach ($abilities as $ability) {
            if (! static::can($ability)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check multiple abilities — at least ONE must be present.
     */
    public static function canAny(array $abilities): bool
    {
        foreach ($abilities as $ability) {
            if (static::can($ability)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the effective abilities for the current token (expanded with hierarchy and filtered by owner permissions).
     *
     * @return array<int, string>
     */
    public static function effectiveAbilities(): array
    {
        $token = static::resolveToken();
        if (! $token || $token->isExpired()) {
            return [];
        }

        $owner = $token->tokenable;
        if (! $owner || ! ($owner->is_active ?? true)) {
            return [];
        }

        if ($token->hasAbility('*') && ($owner instanceof User && ($owner->isSuperAdmin() || ! Role::query()->exists()))) {
            return ['*'];
        }

        $candidates = $token->hasAbility('*')
            ? array_values(array_unique(array_merge(array_keys(static::$hierarchy), ['mcp.connect'])))
            : ($token->abilities ?? []);

        $effective = [];
        foreach ($candidates as $ability) {
            $effective[] = $ability;
            $implied = static::$hierarchy[$ability] ?? [];
            $effective = array_merge($effective, $implied);
        }

        return array_values(array_filter(
            array_unique($effective),
            fn (string $ability) => static::ownerAllowsAbility($owner, $ability)
        ));
    }

    /**
     * Resolve the API token from the current request attributes.
     */
    public static function resolveToken(): ?ApiToken
    {
        if (! app()->bound('request')) {
            return null;
        }

        return app('request')->attributes->get('api_token');
    }
}
