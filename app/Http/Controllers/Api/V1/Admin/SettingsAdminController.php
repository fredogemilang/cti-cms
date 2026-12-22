<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingsRegistry;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SettingsAdminController extends Controller
{
    private const MASK = '********';

    /**
     * List all registered setting groups and their field schemas
     */
    public function index()
    {
        $registry = app(SettingsRegistry::class);
        $groups = $registry->groups();

        $result = [];
        foreach ($groups as $slug => $groupConfig) {
            $fields = $this->sanitizeFieldSchemas($groupConfig['fields'] ?? []);
            $values = array_replace(
                $registry->defaults($slug),
                Setting::forGroup($slug)
            );

            $result[] = [
                'slug' => $slug,
                'label' => $groupConfig['label'],
                'icon' => $groupConfig['icon'],
                'description' => $groupConfig['description'] ?? null,
                'fields' => $fields,
                'values' => $this->maskValues($values, $groupConfig['fields'] ?? []),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Get settings for a specific group
     */
    public function show(string $group)
    {
        $registry = app(SettingsRegistry::class);
        if (! $registry->hasGroup($group)) {
            return response()->json([
                'success' => false,
                'message' => "Settings group [{$group}] is not registered.",
            ], 404);
        }

        $groupConfig = $registry->group($group);
        $fields = $groupConfig['fields'] ?? [];
        $values = array_replace(
            $registry->defaults($group),
            Setting::forGroup($group)
        );

        if (isset($groupConfig['fields'])) {
            $groupConfig['fields'] = $this->sanitizeFieldSchemas($groupConfig['fields']);
        }

        return response()->json([
            'success' => true,
            'group' => $groupConfig,
            'data' => $this->maskValues($values, $fields),
        ]);
    }

    /**
     * Update settings for a specific group
     */
    public function update(Request $request, string $group)
    {
        $registry = app(SettingsRegistry::class);
        if (! $registry->hasGroup($group)) {
            return response()->json([
                'success' => false,
                'message' => "Settings group [{$group}] is not registered.",
            ], 404);
        }

        $fields = $registry->fields($group);
        $payload = $request->all();

        // If client sent back the masked placeholder '********' for a sensitive field,
        // omit it before regex/validation and preserve the existing stored secret.
        $preservedKeys = [];
        foreach ($fields as $field) {
            $key = $field['key'] ?? null;
            if ($key && ($payload[$key] ?? null) === self::MASK && $this->isSensitiveField($key, $field)) {
                unset($payload[$key]);
                $preservedKeys[$key] = true;
            }
        }

        try {
            $validated = $registry->validate($group, $payload);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        foreach (array_keys($preservedKeys) as $preservedKey) {
            unset($validated[$preservedKey]);
        }

        $types = [];
        foreach ($fields as $field) {
            $types[$field['key']] = $this->fieldStorageType($field['type'] ?? 'string');
        }

        Setting::setMany($validated, $group, $types);

        return response()->json([
            'success' => true,
            'message' => "Settings for group [{$group}] updated successfully.",
            'data' => $this->maskValues(Setting::forGroup($group), $fields),
        ]);
    }

    /**
     * Mask sensitive values in an associative settings array.
     *
     * @param  array<string, mixed>  $values
     * @param  array<int, array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    protected function maskValues(array $values, array $fields): array
    {
        $fieldsByKey = [];
        foreach ($fields as $field) {
            if (! empty($field['key'])) {
                $fieldsByKey[$field['key']] = $field;
            }
        }

        foreach ($values as $key => $val) {
            if ($this->isSensitiveField((string) $key, $fieldsByKey[$key] ?? null)) {
                $values[$key] = self::MASK;
            }
        }

        return $values;
    }

    /**
     * Sanitize default values on password/sensitive field definitions so secrets never leak via schema metadata.
     *
     * @param  array<int, array<string, mixed>>  $fields
     * @return array<int, array<string, mixed>>
     */
    protected function sanitizeFieldSchemas(array $fields): array
    {
        foreach ($fields as &$field) {
            $key = (string) ($field['key'] ?? '');
            if ($key !== '' && $this->isSensitiveField($key, $field) && ! empty($field['default'])) {
                $field['default'] = self::MASK;
            }
        }
        unset($field);

        return $fields;
    }

    /**
     * @param  array<string, mixed>|null  $field
     */
    protected function isSensitiveField(string $key, ?array $field = null): bool
    {
        $type = $field['type'] ?? null;
        if ($type === 'password' || ! empty($field['encrypted'])) {
            return true;
        }

        // Boolean and numeric toggles (e.g. auth_password_reset_enabled, auth_password_reset_expire_minutes)
        // are configuration flags, not credential strings.
        if (in_array($type, ['boolean', 'number'], true)) {
            return false;
        }

        $lower = strtolower($key);
        foreach (['secret', 'api_key', 'private_key', 'password'] as $needle) {
            if (str_contains($lower, $needle)) {
                return true;
            }
        }

        return false;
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
}
