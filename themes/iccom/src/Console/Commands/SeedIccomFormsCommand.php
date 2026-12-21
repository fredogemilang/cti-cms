<?php

namespace Themes\Iccom\Console\Commands;

use App\Models\Form;
use App\Models\Setting;
use Illuminate\Console\Command;
use Themes\Iccom\Services\MembershipFormSyncService;

class SeedIccomFormsCommand extends Command
{
    protected $signature = 'iccom:seed-forms';

    protected $description = 'Seed default iCCom Form Builder forms (Join Membership & Partnership Inquiry) and ensure GDPR consent and slot assignments';

    public function handle(): int
    {
        $membershipForm = $this->ensureJoinMembershipForm();
        $partnerForm = $this->ensurePartnershipInquiryForm();
        $talentForm = $this->ensureTalentReferralGdprField();

        $assignments = Setting::get('theme_iccom_form_assignments', []);
        if (! is_array($assignments)) {
            $assignments = [];
        }

        $assignments['membership_form'] ??= $membershipForm->id;
        $assignments['partner_form'] ??= $partnerForm->id;
        if ($talentForm) {
            $assignments['talent_referral_form'] ??= $talentForm->id;
        }

        Setting::set('theme_iccom_form_assignments', $assignments, 'theme', 'array');

        $this->info("Forms ready: membership_form={$membershipForm->id}, partner_form={$partnerForm->id}"
            .($talentForm ? ", talent_referral_form={$talentForm->id}" : ''));

        return self::SUCCESS;
    }

    protected function ensureJoinMembershipForm(): Form
    {
        $form = Form::withTrashed()->firstOrNew([
            'slug' => MembershipFormSyncService::MEMBERSHIP_FORM_SLUG,
        ]);

        if ($form->trashed()) {
            $form->restore();
        }

        if (! $form->exists) {
            $form->fill([
                'name' => 'Join Membership',
                'description' => 'iCCom public membership registration form (synced automatically to Memberships).',
                'is_active' => true,
                'submit_button_text' => 'Submit',
                'confirmations' => [
                    'type' => 'message',
                    'message' => 'Pendaftaran berhasil! Tim kami akan meninjau aplikasi Anda.',
                ],
                'spam_protection' => [
                    'honeypot' => true,
                    'captcha_provider' => 'none',
                ],
            ]);
            $form->save();
        }

        $fields = [
            [
                'label' => 'Name',
                'field_id' => 'name',
                'type' => 'text',
                'placeholder' => 'Name',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'Job Level',
                'field_id' => 'job_level',
                'type' => 'select',
                'placeholder' => 'Select Job Level',
                'is_required' => true,
                'column_width' => 'third',
                'options' => [
                    ['value' => 'Entry Level', 'label' => 'Entry Level'],
                    ['value' => 'Mid Level', 'label' => 'Mid Level'],
                    ['value' => 'Senior Level', 'label' => 'Senior Level'],
                    ['value' => 'Manager', 'label' => 'Manager'],
                    ['value' => 'Director', 'label' => 'Director'],
                    ['value' => 'C-Level', 'label' => 'C-Level'],
                ],
            ],
            [
                'label' => 'Domicile',
                'field_id' => 'domicile',
                'type' => 'domicile',
                'placeholder' => 'Select Domicile',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'E-mail',
                'field_id' => 'email',
                'type' => 'email',
                'placeholder' => 'Email',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'Job Title',
                'field_id' => 'job_title',
                'type' => 'text',
                'placeholder' => 'e.g. Software Engineer',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'Linkedin Account',
                'field_id' => 'linkedin',
                'type' => 'text',
                'placeholder' => 'linkedin.com/in/username',
                'is_required' => false,
                'column_width' => 'third',
            ],
            [
                'label' => 'Phone Number',
                'field_id' => 'phone',
                'type' => 'tel',
                'placeholder' => '08xxxxxxxxxx',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'Institution/Company',
                'field_id' => 'institution',
                'type' => 'text',
                'placeholder' => 'Institution/Company',
                'is_required' => true,
                'column_width' => 'third',
            ],
            [
                'label' => 'Spacer Row 3',
                'field_id' => 'spacer_row_3',
                'type' => 'html',
                'default_value' => '',
                'is_required' => false,
                'column_width' => 'third',
            ],
            [
                'label' => 'Highest Education Level',
                'field_id' => 'education_level',
                'type' => 'select',
                'placeholder' => 'Select Education Level',
                'is_required' => false,
                'column_width' => 'third',
                'options' => [
                    ['value' => 'SMA/SMK', 'label' => 'SMA/SMK'],
                    ['value' => 'D3', 'label' => 'D3'],
                    ['value' => 'S1', 'label' => 'S1'],
                    ['value' => 'S2', 'label' => 'S2'],
                    ['value' => 'S3', 'label' => 'S3'],
                ],
            ],
            [
                'label' => 'Industry',
                'field_id' => 'industry',
                'type' => 'select',
                'placeholder' => 'Select Industry',
                'is_required' => true,
                'column_width' => 'third',
                'options' => [
                    ['value' => 'Technology', 'label' => 'Technology'],
                    ['value' => 'Finance', 'label' => 'Finance'],
                    ['value' => 'Healthcare', 'label' => 'Healthcare'],
                    ['value' => 'Education', 'label' => 'Education'],
                    ['value' => 'Government', 'label' => 'Government'],
                    ['value' => 'Retail', 'label' => 'Retail'],
                    ['value' => 'Manufacturing', 'label' => 'Manufacturing'],
                    ['value' => 'Consulting', 'label' => 'Consulting'],
                    ['value' => 'Other', 'label' => 'Other'],
                ],
            ],
            [
                'label' => 'Spacer Row 4',
                'field_id' => 'spacer_row_4',
                'type' => 'html',
                'default_value' => '',
                'is_required' => false,
                'column_width' => 'third',
            ],
            [
                'label' => 'GDPR Consent',
                'field_id' => 'gdpr_consent',
                'type' => 'gdpr',
                'is_required' => true,
                'column_width' => 'full',
                'advanced_settings' => [
                    'consent_text' => 'I consent to having my personal data processed by Indonesia Cloud Community (iCCom) in accordance with the <a href="/kebijakan-privasi" target="_blank" class="text-decoration-underline">Privacy Policy</a>.',
                ],
            ],
        ];

        $this->seedMissingFields($form, $fields);

        return $form->fresh('fields');
    }

    protected function ensurePartnershipInquiryForm(): Form
    {
        $form = Form::withTrashed()->firstOrNew([
            'slug' => MembershipFormSyncService::PARTNER_FORM_SLUG,
        ]);

        if ($form->trashed()) {
            $form->restore();
        }

        if (! $form->exists) {
            $form->fill([
                'name' => 'Partnership Inquiry',
                'description' => 'Partnership and sponsorship inquiry form displayed on the Partner page.',
                'is_active' => true,
                'submit_button_text' => 'Submit Inquiry',
                'confirmations' => [
                    'type' => 'message',
                    'message' => 'Thank you! Your partnership inquiry has been submitted. We will get back to you soon.',
                ],
                'spam_protection' => [
                    'honeypot' => true,
                    'captcha_provider' => 'none',
                ],
            ]);
            $form->save();
        }

        $fields = [
            [
                'label' => 'Company / Organization Name',
                'field_id' => 'company_name',
                'type' => 'text',
                'placeholder' => 'Your Company Name',
                'is_required' => true,
                'column_width' => 'half',
            ],
            [
                'label' => 'Website',
                'field_id' => 'website',
                'type' => 'url',
                'placeholder' => 'https://',
                'is_required' => false,
                'column_width' => 'half',
            ],
            [
                'label' => 'Contact Person Name',
                'field_id' => 'contact_name',
                'type' => 'text',
                'placeholder' => 'Full Name',
                'is_required' => true,
                'column_width' => 'half',
            ],
            [
                'label' => 'Email Address',
                'field_id' => 'email',
                'type' => 'email',
                'placeholder' => 'email@company.com',
                'is_required' => true,
                'column_width' => 'half',
            ],
            [
                'label' => 'Partnership Type',
                'field_id' => 'partnership_type',
                'type' => 'select',
                'placeholder' => 'Choose partnership type...',
                'is_required' => true,
                'column_width' => 'full',
                'options' => [
                    ['value' => 'corporate', 'label' => 'Corporate Partner (Sponsorship)'],
                    ['value' => 'university', 'label' => 'University Partner (Education)'],
                    ['value' => 'community', 'label' => 'Community Partner (Collaboration)'],
                    ['value' => 'media', 'label' => 'Media Partner'],
                    ['value' => 'other', 'label' => 'Other'],
                ],
            ],
            [
                'label' => 'Message / Proposal Summary',
                'field_id' => 'message',
                'type' => 'textarea',
                'placeholder' => "Tell us how you'd like to partner with us...",
                'is_required' => true,
                'column_width' => 'full',
                'advanced_settings' => [
                    'rows' => 5,
                ],
            ],
            [
                'label' => 'GDPR Consent',
                'field_id' => 'gdpr_consent',
                'type' => 'gdpr',
                'is_required' => true,
                'column_width' => 'full',
                'advanced_settings' => [
                    'consent_text' => 'I consent to having my personal and company data processed by Indonesia Cloud Community (iCCom) to respond to this inquiry in accordance with the <a href="/kebijakan-privasi" target="_blank" class="text-decoration-underline">Privacy Policy</a>.',
                ],
            ],
        ];

        $this->seedMissingFields($form, $fields);

        return $form->fresh('fields');
    }

    protected function ensureTalentReferralGdprField(): ?Form
    {
        $talentForm = Form::where('slug', MembershipFormSyncService::TALENT_REFERRAL_FORM_SLUG)->first();
        if (! $talentForm) {
            return null;
        }

        if (! $talentForm->fields()->where('type', 'gdpr')->exists()) {
            $nextOrder = ((int) $talentForm->fields()->max('order')) + 1;
            $talentForm->fields()->create([
                'label' => 'GDPR Consent',
                'field_id' => 'gdpr_consent',
                'type' => 'gdpr',
                'order' => $nextOrder,
                'is_required' => true,
                'column_width' => 'full',
                'advanced_settings' => [
                    'consent_text' => "I agree that my data may be shared with iCCom's partner companies for career opportunities.",
                ],
            ]);
        }

        return $talentForm->fresh('fields');
    }

    /**
     * Populate initial fields only when the form has no fields yet; otherwise ensure a GDPR consent field exists.
     */
    protected function seedMissingFields(Form $form, array $fields): void
    {
        if ($form->fields()->count() === 0) {
            foreach ($fields as $index => $fieldData) {
                $form->fields()->create($fieldData + ['order' => $index]);
            }

            return;
        }

        if (! $form->fields()->where('type', 'gdpr')->exists()) {
            $gdprField = collect($fields)->firstWhere('type', 'gdpr');
            if ($gdprField) {
                $nextOrder = ((int) $form->fields()->max('order')) + 1;
                $form->fields()->create($gdprField + ['order' => $nextOrder]);
            }
        }
    }
}
