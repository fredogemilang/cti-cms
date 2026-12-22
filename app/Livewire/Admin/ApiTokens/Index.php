<?php

namespace App\Livewire\Admin\ApiTokens;

use App\Models\ApiToken;
use Livewire\Component;

class Index extends Component
{
    public string $name = '';

    public string $allowedIps = '';

    public int $rateLimit = 60;

    public ?string $newPlaintextToken = null;

    public function create(): void
    {
        $this->checkPermission();
        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'rateLimit' => ['required', 'integer', 'min:1', 'max:6000'],
        ]);

        $user = auth()->user();
        $ips = array_filter(array_map('trim', explode(',', $this->allowedIps)));
        $abilities = $user->isSuperAdmin() ? ['*'] : ['admin'];

        $result = ApiToken::generateFor(
            $user,
            $this->name,
            $abilities,
            $ips,
            $this->rateLimit,
        );

        $this->newPlaintextToken = $result['plaintext'];
        $this->reset(['name', 'allowedIps']);
        $this->rateLimit = 60;
        activity()->log('api-token.created', $user, "API token created: {$result['model']->name}");
    }

    public function revoke(int $id): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.revoke'), 403);
        $token = ApiToken::where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->findOrFail($id);
        $token->delete();
        activity()->log('api-token.revoked', $user, "API token revoked: {$token->name}");
        session()->flash('success', 'Token revoked.');
    }

    protected function checkPermission(): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.create'), 403);
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user && ($user->is_active ?? true) && $user->hasPermission('api-tokens.view'), 403);

        $tokens = ApiToken::where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->latest()->get();

        return view('livewire.admin.api-tokens.index', compact('tokens'));
    }
}
