<?php

namespace Tests\Feature;

use App\Models\Form;
use App\Models\FormEntry;
use App\Support\Action;
use App\Support\Filter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormHooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_process_submission_invokes_validate_data_and_submitted_hooks(): void
    {
        $form = Form::create([
            'name' => 'Hooked Form',
            'slug' => 'hooked-form',
            'is_active' => true,
            'submit_button_text' => 'Send',
            'confirmations' => ['type' => 'message', 'message' => 'Done!'],
            'spam_protection' => ['honeypot' => false, 'captcha_provider' => 'none'],
        ]);

        $form->fields()->createMany([
            [
                'label' => 'Spacer',
                'field_id' => 'spacer_1',
                'type' => 'html',
                'order' => 0,
                'is_required' => false,
                'column_width' => 'full',
            ],
            [
                'label' => 'Email',
                'field_id' => 'email',
                'type' => 'email',
                'order' => 1,
                'is_required' => true,
                'column_width' => 'full',
            ],
        ]);

        $submittedEntry = null;

        Filter::add('form.validate_submission', function (array $errors, Form $submittedForm, array $validatedData, array $rawData) use ($form) {
            if ($submittedForm->id === $form->id && ($rawData['block_me'] ?? false)) {
                $errors['email'] = 'Blocked by custom validation hook.';
            }

            return $errors;
        });

        Filter::add('form.submission_data', function (array $validatedData, Form $submittedForm) use ($form) {
            if ($submittedForm->id === $form->id && isset($validatedData['email'])) {
                $validatedData['email'] = strtolower(trim((string) $validatedData['email']));
            }

            return $validatedData;
        });

        Action::add('form.submitted', function (Form $submittedForm, FormEntry $entry) use ($form, &$submittedEntry) {
            if ($submittedForm->id === $form->id) {
                $submittedEntry = $entry;
            }
        });

        $failed = $form->processSubmission([
            'email' => 'USER@EXAMPLE.COM',
            'block_me' => true,
        ]);

        $this->assertFalse($failed['success']);
        $this->assertSame('Blocked by custom validation hook.', $failed['errors']['email'] ?? null);
        $this->assertNull($submittedEntry);
        $this->assertSame(0, FormEntry::count());

        $passed = $form->processSubmission([
            'email' => 'USER@EXAMPLE.COM',
        ]);

        $this->assertTrue($passed['success']);
        $this->assertInstanceOf(FormEntry::class, $submittedEntry);
        $this->assertSame('user@example.com', $submittedEntry->data['email']);
        $this->assertArrayNotHasKey('spacer_1', $submittedEntry->data);
    }
}
