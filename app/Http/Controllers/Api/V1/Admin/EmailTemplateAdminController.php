<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Models\EmailTemplateVersion;
use Illuminate\Http\Request;

class EmailTemplateAdminController extends Controller
{
    /**
     * List all email templates
     */
    public function index()
    {
        $templates = EmailTemplate::withCount('versions')->get();

        return response()->json([
            'success' => true,
            'data' => $templates,
        ]);
    }

    /**
     * Show single email template details with version history
     */
    public function show(int $id)
    {
        $template = EmailTemplate::with('versions')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $template,
        ]);
    }

    /**
     * Update an email template
     */
    public function update(Request $request, int $id)
    {
        $template = EmailTemplate::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'sometimes|required|string|max:255',
            'body_html' => 'sometimes|required|string',
            'body_text' => 'nullable|string',
            'description' => 'nullable|string',
            'change_summary' => 'nullable|string',
        ]);

        unset($validated['change_summary']);

        // Save current version before updating
        EmailTemplateVersion::create([
            'template_id' => $template->id,
            'subject' => $template->subject,
            'body_html' => $template->body_html,
            'edited_by' => auth()->id(),
            'created_at' => now(),
        ]);

        $template->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Email template updated successfully.',
            'data' => $template->fresh('versions'),
        ]);
    }
}
