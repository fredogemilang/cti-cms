<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use App\Services\CacheManager;
use App\Services\SettingsRegistry;
use App\Settings\Contracts\SettingsAction;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.admin')]
class SettingsPage extends Component
{
    #[Locked]
    public string $group;

    /** @var array<string, mixed> Current form values keyed by setting key. */
    public array $values = [];

    /** @var array<string, bool> Tracks which password-type settings already have a stored secret. */
    #[Locked]
    public array $configuredPasswords = [];

    /** Receives media-selected events from the media picker component. */
    #[On('media-selected')]
    public function onMediaSelected(string $mediaPath, ?string $field = null): void
    {
        if ($field) {
            $key = str_replace('values.', '', $field);
            if (array_key_exists($key, $this->values)) {
                $this->values[$key] = $mediaPath;
            }
        }
    }

    /** Receives media-removed events from the media picker component. */
    #[On('media-removed')]
    public function onMediaRemoved(?string $field = null): void
    {
        if ($field) {
            $key = str_replace('values.', '', $field);
            if (array_key_exists($key, $this->values)) {
                $this->values[$key] = null;
            }
        }
    }

    public function mount(string $group = 'general'): void
    {
        $registry = app(SettingsRegistry::class);

        abort_unless($registry->hasGroup($group), 404, "Settings group [{$group}] is not registered.");

        $this->group = $group;

        $stored = Setting::forGroup($group);

        // Hydrate from defaults, then overlay stored values
        $this->values = array_replace(
            $registry->defaults($group),
            $stored,
        );

        // Never leak plaintext secrets into wire:snapshot
        $this->configuredPasswords = [];
        foreach ($registry->fields($group) as $field) {
            if (($field['type'] ?? '') === 'password') {
                $key = $field['key'];
                $this->configuredPasswords[$key] = ! empty($stored[$key] ?? null);
                $this->values[$key] = '';
            }
        }
    }

    public function runAction(int $index): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        $registry = app(SettingsRegistry::class);
        $actions = $registry->group($this->group)['actions'] ?? [];
        $action = $actions[$index] ?? null;

        if (! $action || empty($action['handler'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Unknown action.']);

            return;
        }

        $handler = app($action['handler']);
        if (! $handler instanceof SettingsAction) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Action handler is not a SettingsAction.']);

            return;
        }

        $actionValues = $this->values;
        foreach ($registry->fields($this->group) as $field) {
            if (($field['type'] ?? '') === 'password') {
                $key = $field['key'];
                if (($actionValues[$key] ?? '') === '' && ($this->configuredPasswords[$key] ?? false)) {
                    $actionValues[$key] = (string) Setting::get($key, '');
                }
            }
        }

        $result = $handler->handle($actionValues);
        $this->dispatch('notify', $result);
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        $registry = app(SettingsRegistry::class);

        $passwordKeys = [];
        $dataToValidate = $this->values;
        foreach ($registry->fields($this->group) as $field) {
            if (($field['type'] ?? '') === 'password') {
                $key = $field['key'];
                $passwordKeys[] = $key;
                if (($dataToValidate[$key] ?? '') === '') {
                    $dataToValidate[$key] = null;
                }
            }
        }

        try {
            $validated = $registry->validate($this->group, $dataToValidate);
        } catch (ValidationException $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Please fix the errors below.']);
            throw $e;
        }

        foreach ($passwordKeys as $key) {
            $submitted = $this->values[$key] ?? '';
            if ($submitted === '' || $submitted === null) {
                unset($validated[$key]);
            } else {
                $this->configuredPasswords[$key] = true;
                $this->values[$key] = '';
            }
        }

        $types = [];
        foreach ($registry->fields($this->group) as $field) {
            if (($field['type'] ?? '') === 'info') {
                continue;
            }
            $types[$field['key']] = $this->fieldStorageType($field['type'] ?? 'string');
        }

        Setting::setMany($validated, $this->group, $types);
        Setting::flushMemo();
        CacheManager::purgeAll();

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Settings saved and cache cleared.']);
    }

    protected function fieldStorageType(string $uiType): string
    {
        return match ($uiType) {
            'boolean' => 'boolean',
            'number' => 'integer',
            'multiselect', 'tags', 'array' => 'array',
            default => 'string',
        };
    }

    public function render()
    {
        $registry = app(SettingsRegistry::class);

        return view('livewire.admin.settings.settings-page', [
            'currentGroup' => $registry->group($this->group),
            'allGroups' => $registry->groups(),
            'fields' => $registry->fields($this->group),
        ]);
    }
}
