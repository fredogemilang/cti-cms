<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;

class RedirectAdminController extends Controller
{
    /**
     * List active redirect rules (Public / Edge CDN endpoint)
     */
    public function publicList()
    {
        $redirects = Redirect::where('is_active', true)
            ->select(['from_path', 'to_url', 'status_code', 'is_regex'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $redirects,
        ]);
    }

    /**
     * List all redirect rules (Admin endpoint)
     */
    public function index(Request $request)
    {
        $perPage = min(100, max(1, (int) $request->query('per_page', 20)));
        $redirects = Redirect::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $redirects,
        ]);
    }

    /**
     * Create a new Redirect rule
     */
    public function store(Request $request)
    {
        $this->normalizeLegacyAliases($request);

        $validated = $request->validate([
            'from_path' => ['required', 'string', 'max:500'],
            'to_url' => ['required', 'string', 'max:1000', $this->safeTargetRule()],
            'status_code' => ['nullable', 'integer', 'in:301,302,307,308'],
            'is_regex' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (! ($validated['is_regex'] ?? false) && ! str_starts_with($validated['from_path'], '/')) {
            $validated['from_path'] = '/'.$validated['from_path'];
        }

        if (! empty($validated['is_regex']) && ! $this->isValidRegex($validated['from_path'])) {
            return response()->json([
                'message' => 'Invalid regex pattern.',
                'errors' => ['from_path' => ['Invalid regex pattern.']],
            ], 422);
        }

        $validated['status_code'] = $validated['status_code'] ?? 301;
        $redirect = Redirect::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Redirect rule created successfully.',
            'data' => $redirect,
        ], 201);
    }

    /**
     * Update a Redirect rule
     */
    public function update(Request $request, int $id)
    {
        $redirect = Redirect::findOrFail($id);
        $this->normalizeLegacyAliases($request);

        $validated = $request->validate([
            'from_path' => ['sometimes', 'required', 'string', 'max:500'],
            'to_url' => ['sometimes', 'required', 'string', 'max:1000', $this->safeTargetRule()],
            'status_code' => ['nullable', 'integer', 'in:301,302,307,308'],
            'is_regex' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $isRegex = array_key_exists('is_regex', $validated) ? (bool) $validated['is_regex'] : (bool) $redirect->is_regex;
        if (isset($validated['from_path'])) {
            if (! $isRegex && ! str_starts_with($validated['from_path'], '/')) {
                $validated['from_path'] = '/'.$validated['from_path'];
            }
            if ($isRegex && ! $this->isValidRegex($validated['from_path'])) {
                return response()->json([
                    'message' => 'Invalid regex pattern.',
                    'errors' => ['from_path' => ['Invalid regex pattern.']],
                ], 422);
            }
        }

        $redirect->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Redirect rule updated successfully.',
            'data' => $redirect,
        ]);
    }

    /**
     * Delete a Redirect rule
     */
    public function destroy(int $id)
    {
        $redirect = Redirect::findOrFail($id);
        $redirect->delete();

        return response()->json([
            'success' => true,
            'message' => 'Redirect rule deleted successfully.',
        ]);
    }

    protected function normalizeLegacyAliases(Request $request): void
    {
        $merged = [];
        if ($request->has('source_path') && ! $request->has('from_path')) {
            $merged['from_path'] = $request->input('source_path');
        }
        if ($request->has('target_url') && ! $request->has('to_url')) {
            $merged['to_url'] = $request->input('target_url');
        }
        if (! empty($merged)) {
            $request->merge($merged);
        }
    }

    protected function safeTargetRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $raw = trim((string) $value);
            if ($raw === '') {
                $fail("The {$attribute} field is required.");

                return;
            }

            // Strip control characters and whitespace that browsers ignore when parsing URL schemes
            $normalized = strtolower((string) preg_replace('/[\x00-\x20]+/', '', $raw));
            foreach (['javascript:', 'data:', 'vbscript:', 'file:', 'blob:'] as $disallowed) {
                if (str_starts_with($normalized, $disallowed)) {
                    $fail("The {$attribute} contains a disallowed URL scheme.");

                    return;
                }
            }

            // Allow internal relative paths starting with a single '/' (reject protocol-relative '//')
            if (str_starts_with($raw, '/')) {
                if (str_starts_with($raw, '//')) {
                    $fail("Protocol-relative URLs are not permitted for {$attribute}.");
                }

                return;
            }

            $scheme = strtolower((string) parse_url($raw, PHP_URL_SCHEME));
            if (! in_array($scheme, ['http', 'https'], true) || filter_var($raw, FILTER_VALIDATE_URL) === false) {
                $fail("The {$attribute} must be a relative path starting with '/' or a valid http(s) URL.");
            }
        };
    }

    protected function isValidRegex(string $pattern): bool
    {
        if (! preg_match('/^([\/#~|!@%&]).+\1[imsxuADSUXJ]*$/', $pattern)) {
            $pattern = '#'.str_replace('#', '\\#', $pattern).'#';
        }

        return @preg_match($pattern, '') !== false;
    }
}
