<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function submit(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)
            ->where('is_active', true)
            ->with('fields')
            ->firstOrFail();

        $result = $form->processSubmission($request->all(), $request);

        if (! ($result['success'] ?? false)) {
            return response()->json([
                'ok' => false,
                'success' => false,
                'errors' => $result['errors'] ?? [],
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'success' => true,
            'message' => $form->getConfirmationMessage(),
            'entry_id' => $result['entry']->id,
        ], 201);
    }
}
