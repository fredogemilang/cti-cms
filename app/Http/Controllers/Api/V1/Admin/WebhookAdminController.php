<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webhook;
use App\Models\WebhookDelivery;
use App\Support\SafeUrlValidator;
use Closure;
use Illuminate\Http\Request;
use InvalidArgumentException;

class WebhookAdminController extends Controller
{
    /**
     * List all webhooks
     */
    public function index()
    {
        $webhooks = Webhook::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $webhooks,
        ]);
    }

    /**
     * Create a new Webhook
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:500', $this->safeWebhookUrlRule()],
            'events' => ['required', 'array', 'min:1'],
            'events.*' => ['string', 'max:100'],
            'secret' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $signingSecret = (isset($validated['secret']) && $validated['secret'] !== '')
            ? $validated['secret']
            : Webhook::generateSecret();
        unset($validated['secret']);

        $validated['signing_secret'] = $signingSecret;
        $validated['created_by'] = auth()->id();

        $webhook = Webhook::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Webhook created successfully.',
            'data' => $webhook,
        ], 201);
    }

    /**
     * Update a Webhook
     */
    public function update(Request $request, int $id)
    {
        $webhook = Webhook::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'url' => ['sometimes', 'required', 'url', 'max:500', $this->safeWebhookUrlRule()],
            'events' => ['sometimes', 'required', 'array', 'min:1'],
            'events.*' => ['string', 'max:100'],
            'secret' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('secret', $validated)) {
            if ($validated['secret'] !== null && $validated['secret'] !== '') {
                $validated['signing_secret'] = $validated['secret'];
            }
            unset($validated['secret']);
        }

        $webhook->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Webhook updated successfully.',
            'data' => $webhook,
        ]);
    }

    /**
     * Delete a Webhook
     */
    public function destroy(int $id)
    {
        $webhook = Webhook::findOrFail($id);
        $webhook->delete();

        return response()->json([
            'success' => true,
            'message' => 'Webhook deleted successfully.',
        ]);
    }

    /**
     * List deliveries log for a Webhook
     */
    public function deliveries(int $id)
    {
        $webhook = Webhook::findOrFail($id);
        $deliveries = WebhookDelivery::where('webhook_id', $webhook->id)->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $deliveries,
        ]);
    }

    protected function safeWebhookUrlRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            try {
                SafeUrlValidator::validate((string) $value);
            } catch (InvalidArgumentException $e) {
                $fail($e->getMessage());
            }
        };
    }
}
