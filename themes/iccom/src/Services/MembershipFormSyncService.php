<?php

namespace Themes\Iccom\Services;

use App\Models\Form;
use App\Models\FormEntry;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MembershipFormSyncService
{
    public const MEMBERSHIP_FORM_SLUG = 'join-membership';

    public const PARTNER_FORM_SLUG = 'partnership-inquiry';

    public const TALENT_REFERRAL_FORM_SLUG = 'talent-referral';

    private const MEMBERSHIP_MODEL = 'Plugins\\Membership\\Models\\Membership';

    /**
     * Determine whether the given form acts as the Join Membership form.
     */
    public function isMembershipForm(Form $form): bool
    {
        if ($form->slug === self::MEMBERSHIP_FORM_SLUG) {
            return true;
        }

        $assignments = Setting::get('theme_iccom_form_assignments', []);

        return is_array($assignments)
            && (int) ($assignments['membership_form'] ?? 0) === (int) $form->id;
    }

    /**
     * Validate custom iCCom rules (domicile "Other", phone digit count, LinkedIn URL, duplicate member email).
     */
    public function validateSubmission(array $errors, Form $form, array $validatedData, array $rawData): array
    {
        $domicileFields = $form->fields->where('type', 'domicile');
        foreach ($domicileFields as $domicileField) {
            $fieldId = $domicileField->field_id;
            $selectedDomicile = $validatedData[$fieldId] ?? ($rawData[$fieldId] ?? null);
            $otherValue = trim((string) ($rawData[$fieldId.'_other'] ?? ''));

            if ($selectedDomicile === 'Other' && $otherValue === '') {
                $errors[$fieldId] = 'Please specify your domicile.';
            }
        }

        if (! $this->isMembershipForm($form)) {
            return $errors;
        }

        $phone = (string) ($validatedData['phone'] ?? ($rawData['phone'] ?? ''));
        if ($phone !== '' && ! isset($errors['phone'])) {
            $cleanedPhone = preg_replace('/[^\d]/', '', $phone);
            if (strlen((string) $cleanedPhone) < 9 || strlen((string) $cleanedPhone) > 13) {
                $errors['phone'] = 'The phone number must be between 9 and 13 digits.';
            }
        }

        $linkedin = trim((string) ($validatedData['linkedin'] ?? ($rawData['linkedin'] ?? '')));
        if ($linkedin !== '' && ! isset($errors['linkedin'])) {
            if (! preg_match('/^(https?:\/\/)?(www\.)?linkedin\.com\/.*$/i', $linkedin)) {
                $errors['linkedin'] = 'LinkedIn account must be a valid LinkedIn URL.';
            }
        }

        $email = trim((string) ($validatedData['email'] ?? ($rawData['email'] ?? '')));
        if ($email !== '' && ! isset($errors['email']) && $this->membershipPluginReady()) {
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $membershipModel = $this->membershipModel();
                $existingMembership = $membershipModel::withTrashed()->where('user_id', $existingUser->id)->first();
                if ($existingMembership && ! $existingMembership->trashed()) {
                    $errors['email'] = 'Email ini sudah terdaftar sebagai member.';
                }
            }
        }

        return $errors;
    }

    /**
     * Resolve "Other" domicile selections into the custom text input before storing the FormEntry.
     */
    public function normalizeSubmissionData(array $validatedData, Form $form, array $rawData): array
    {
        foreach ($form->fields->where('type', 'domicile') as $domicileField) {
            $fieldId = $domicileField->field_id;
            $otherValue = trim((string) ($rawData[$fieldId.'_other'] ?? ''));

            if (($validatedData[$fieldId] ?? null) === 'Other' && $otherValue !== '') {
                $validatedData[$fieldId] = $otherValue;
            }
        }

        return $validatedData;
    }

    /**
     * Synchronize validated Join Membership form submissions into Users and Memberships (Option B).
     */
    public function syncSubmittedEntry(Form $form, FormEntry $entry, array $validatedData): ?object
    {
        if (! $this->isMembershipForm($form) || ! $this->membershipPluginReady()) {
            return null;
        }

        $email = trim((string) ($validatedData['email'] ?? ''));
        $name = trim((string) ($validatedData['name'] ?? ''));
        if ($email === '' || $name === '') {
            return null;
        }

        return DB::transaction(function () use ($email, $name, $validatedData, $entry) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(16)),
                ]);
            }

            $membershipData = [
                'user_id' => $user->id,
                'status' => 'pending',
                'metadata' => [
                    'phone' => $validatedData['phone'] ?? null,
                    'job_level' => $validatedData['job_level'] ?? null,
                    'job_title' => $validatedData['job_title'] ?? null,
                    'domicile' => $validatedData['domicile'] ?? null,
                    'institution' => $validatedData['institution'] ?? null,
                    'industry' => $validatedData['industry'] ?? null,
                    'education_level' => $validatedData['education_level'] ?? null,
                    'linkedin' => $validatedData['linkedin'] ?? null,
                    'form_entry_id' => $entry->id,
                ],
            ];

            $membershipModel = $this->membershipModel();
            $existingMembership = $membershipModel::withTrashed()->where('user_id', $user->id)->first();

            if ($existingMembership) {
                $existingMembership->restore();
                $existingMembership->update($membershipData);

                return $existingMembership->fresh();
            }

            return $membershipModel::create($membershipData);
        });
    }

    protected function membershipModel(): string
    {
        return self::MEMBERSHIP_MODEL;
    }

    protected function membershipPluginReady(): bool
    {
        return function_exists('is_plugin_active')
            && is_plugin_active('membership')
            && class_exists(self::MEMBERSHIP_MODEL);
    }
}
