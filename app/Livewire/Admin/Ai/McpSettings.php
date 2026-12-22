<?php

namespace App\Livewire\Admin\Ai;

use App\Models\Activity;
use App\Models\ApiToken;
use Livewire\Component;

class McpSettings extends Component
{
    // Token creation form
    public string $tokenName = '';

    public string $tokenTier = 'editor';

    public string $allowedIps = '';

    public int $rateLimit = 120;

    public ?string $newPlaintextToken = null;

    // MCP status
    public bool $mcpEnabled = true;

    // Tabs
    public string $activeTab = 'tokens';

    public function getTiersProperty(): array
    {
        $tiers = ApiToken::mcpTiers();

        if (! auth()->user()?->isSuperAdmin()) {
            unset($tiers['admin']);
        }

        return $tiers;
    }

    public function updatedTokenTier(string $value): void
    {
        $tiers = $this->getTiersProperty();
        if (isset($tiers[$value])) {
            $this->rateLimit = $tiers[$value]['rate_limit'];
        }
    }

    public function createToken(): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.create'), 403);

        if ($this->tokenTier === 'admin' && ! $user->isSuperAdmin()) {
            abort(403, 'Only Super Admins can create admin-tier MCP tokens.');
        }

        $tiers = ApiToken::mcpTiers();

        $this->validate([
            'tokenName' => ['required', 'string', 'max:100'],
            'tokenTier' => ['required', 'string', 'in:'.implode(',', array_keys($tiers))],
            'rateLimit' => ['required', 'integer', 'min:1', 'max:6000'],
        ]);

        $chosenTier = $this->tokenTier;
        $tier = $tiers[$chosenTier];
        $ips = array_filter(array_map('trim', explode(',', $this->allowedIps)));

        $result = ApiToken::generateFor(
            $user,
            "[MCP] {$this->tokenName}",
            $tier['abilities'],
            $ips,
            $this->rateLimit,
        );

        $this->newPlaintextToken = $result['plaintext'];
        $this->reset(['tokenName', 'allowedIps']);
        $this->tokenTier = 'editor';
        $this->rateLimit = 120;

        activity()->log('mcp-token.created', $user, "MCP token created: {$result['model']->name} (tier: {$chosenTier})");
    }

    public function revokeToken(int $id): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.revoke'), 403);

        $query = ApiToken::where('name', 'like', '[MCP]%');

        // Prevent IDOR: non-superadmins can only revoke their own tokens
        if (! $user->isSuperAdmin()) {
            $query->where('tokenable_type', $user->getMorphClass())
                ->where('tokenable_id', $user->id);
        }

        $token = $query->findOrFail($id);
        $name = $token->name;
        $token->delete();

        activity()->log('mcp-token.revoked', $user, "MCP token revoked: {$name}");
        session()->flash('success', "Token \"{$name}\" revoked.");
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.view'), 403);

        // MCP tokens only (prefixed with [MCP]), scoped to owner unless Super Admin
        $tokensQuery = ApiToken::where('name', 'like', '[MCP]%');
        if (! $user->isSuperAdmin()) {
            $tokensQuery->where('tokenable_type', $user->getMorphClass())
                ->where('tokenable_id', $user->id);
        }
        $tokens = $tokensQuery->latest()->get();

        // High-performance SQL aggregates for 30-day activity stats
        $baseQuery = Activity::whereJsonContains('properties->source', 'mcp')
            ->where('created_at', '>=', now()->subDays(30));

        if (! $user->isSuperAdmin()) {
            $baseQuery->where('user_id', $user->id);
        }

        $totalOps = (clone $baseQuery)->count();
        $byAction = (clone $baseQuery)->groupBy('action')
            ->selectRaw('action, count(*) as total')
            ->pluck('total', 'action')
            ->toArray();

        $popularTools = (clone $baseQuery)->whereNotNull('description')
            ->groupBy('description')
            ->selectRaw('description, count(*) as total')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'description')
            ->toArray();

        $stats = [
            'total_tokens' => $tokens->count(),
            'active_tokens' => $tokens->filter(fn ($t) => $t->last_used_at && $t->last_used_at->isAfter(now()->subDays(7)))->count(),
            'total_operations_30d' => $totalOps,
            'operations_by_action' => $byAction,
            'popular_tools' => $popularTools,
        ];

        // Recent activity
        $recentActivityQuery = Activity::whereJsonContains('properties->source', 'mcp')
            ->with('user');
        if (! $user->isSuperAdmin()) {
            $recentActivityQuery->where('user_id', $user->id);
        }
        $recentActivity = $recentActivityQuery
            ->latest('created_at')
            ->take(20)
            ->get();

        return view('livewire.admin.ai.mcp-settings', [
            'tokens' => $tokens,
            'tiers' => $this->getTiersProperty(),
            'stats' => $stats,
            'recentActivity' => $recentActivity,
        ]);
    }
}
