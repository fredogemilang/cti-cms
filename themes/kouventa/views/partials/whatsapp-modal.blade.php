@php
    $theme = active_theme();
    $assignments = setting("theme_{$theme->slug}_form_assignments", []);
    $waFormId = $assignments['whatsapp_chat_form'] ?? null;
    $waForm = $waFormId
        ? \App\Models\Form::with('fields')->find($waFormId)
        : \App\Models\Form::where('slug', 'whatsapp-chat')->where('is_active', true)->with('fields')->first();

    $waVerifierActive = function_exists('is_plugin_active') && is_plugin_active('whatsapp-verifier');
    $waSendOtpUrl = ($waVerifierActive && \Illuminate\Support\Facades\Route::has('plugins.whatsapp-verifier.send-otp'))
        ? route('plugins.whatsapp-verifier.send-otp')
        : '';
    $waVerifyOtpUrl = ($waVerifierActive && \Illuminate\Support\Facades\Route::has('plugins.whatsapp-verifier.verify-otp'))
        ? route('plugins.whatsapp-verifier.verify-otp')
        : '';

    $resolveModalLabel = static function (string $rawLabel, ?string $localized): string {
        $label = $localized ?: $rawLabel;
        if (app()->getLocale() !== 'en' && $label === $rawLabel) {
            $translated = t('kouventa.' . $rawLabel, $rawLabel);
            if ($translated === $rawLabel && strcasecmp($rawLabel, 'WhatsApp Number') === 0) {
                $translated = t('kouventa.WhatsApp number', 'Nomor WhatsApp');
            }
            $label = $translated;
        }
        return $label;
    };

    $defaultErrorMessages = [
        'name' => t('kouventa.Please enter your name', 'Please enter your name'),
        'working_email' => t('kouventa.Please enter your email', 'Please enter your email'),
        'company' => t('kouventa.Please enter your company', 'Please enter your company'),
        'job_role' => t('kouventa.Please select your job role', 'Please select your job role'),
        'position' => t('kouventa.Please select your position', 'Please select your position'),
        'consent' => t('kouventa.Please accept the privacy policy', 'Please accept the privacy policy'),
    ];

    $waFieldsList = [];
    if ($waForm && $waForm->fields->isNotEmpty()) {
        foreach ($waForm->fields as $field) {
            if ($field->type === 'hidden') {
                continue;
            }
            $fieldId = $field->field_id;
            $rawLabel = (string) ($field->getRawOriginal('label') ?? $field->label ?? '');
            $label = $resolveModalLabel($rawLabel, $field->localizedLabel());

            $rawPlaceholder = (string) ($field->getRawOriginal('placeholder') ?? $field->placeholder ?? '');
            $placeholder = (string) ($field->localizedPlaceholder() ?: $rawPlaceholder);
            if (app()->getLocale() !== 'en' && $placeholder === $rawPlaceholder && $rawPlaceholder !== '') {
                $placeholder = t('kouventa.' . $rawPlaceholder, $rawPlaceholder);
            }

            $isWaPhone = $waVerifierActive && (
                in_array($field->type, ['tel', 'wa_verified_phone'], true)
                || $fieldId === 'phone'
                || str_contains(strtolower($fieldId), 'phone')
                || str_contains(strtolower($fieldId), 'whatsapp')
            );

            $isConsent = in_array($field->type, ['gdpr', 'terms', 'checkbox'], true);
            $isFull = ($field->column_width === 'full'
                || $field->column_width === 12
                || in_array($field->type, ['textarea', 'gdpr', 'terms', 'checkbox', 'wa_verified_phone', 'tel'], true)
                || $isWaPhone);

            $consentText = '';
            if (in_array($field->type, ['gdpr', 'terms'], true)) {
                $consentText = $field->advanced_settings['consent_text'] ?? $label;
                if (app()->getLocale() === 'id') {
                    $consentKey = 'kouventa.consent_whatsapp-chat';
                    $translatedConsent = t($consentKey, $consentText);
                    $consentText = $translatedConsent !== $consentKey ? $translatedConsent : t('kouventa.' . $consentText, $consentText);
                }
            }

            $options = [];
            if ($field->type === 'select') {
                foreach ($field->options ?? [] as $opt) {
                    $val = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                    $lbl = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                    $options[] = ['value' => (string) $val, 'label' => t('kouventa.' . $lbl, $lbl)];
                }
            }

            $waFieldsList[] = [
                'id' => $fieldId,
                'type' => $field->type,
                'label' => $label,
                'placeholder' => $isWaPhone && $placeholder === '' ? '0812 3456 7890' : $placeholder,
                'required' => (bool) $field->is_required,
                'isFull' => $isFull,
                'isWaPhone' => $isWaPhone,
                'isConsent' => $isConsent,
                'consentText' => $consentText,
                'options' => $options,
                'requiredMessage' => $defaultErrorMessages[$fieldId] ?? t('kouventa.This field is required', 'This field is required'),
            ];
        }
    } else {
        $waFieldsList = [
            ['id' => 'name', 'type' => 'text', 'label' => t('kouventa.Name', 'Name'), 'placeholder' => 'John Doe', 'required' => true, 'isFull' => true, 'isWaPhone' => false, 'isConsent' => false, 'consentText' => '', 'options' => [], 'requiredMessage' => $defaultErrorMessages['name']],
            ['id' => 'working_email', 'type' => 'email', 'label' => t('kouventa.Working Email', 'Working Email'), 'placeholder' => 'john.doe@corporate.com', 'required' => true, 'isFull' => false, 'isWaPhone' => false, 'isConsent' => false, 'consentText' => '', 'options' => [], 'requiredMessage' => $defaultErrorMessages['working_email']],
            ['id' => 'company', 'type' => 'text', 'label' => t('kouventa.Company', 'Company'), 'placeholder' => 'PT. Corporate', 'required' => true, 'isFull' => false, 'isWaPhone' => false, 'isConsent' => false, 'consentText' => '', 'options' => [], 'requiredMessage' => $defaultErrorMessages['company']],
            ['id' => 'job_role', 'type' => 'select', 'label' => t('kouventa.Job Role', 'Job Role'), 'placeholder' => t('kouventa.Choose Job Role', 'Choose Job Role'), 'required' => true, 'isFull' => false, 'isWaPhone' => false, 'isConsent' => false, 'consentText' => '', 'options' => array_map(fn($o) => ['value' => $o, 'label' => t('kouventa.' . $o, $o)], ['Developer/DBA/System Analysis', 'Finance', 'HR', 'IT/MIS', 'Legal', 'Logistic/Purchasing', 'Management Operational', 'Media', 'Pre-Sales', 'Sales/Frontliner', 'System Engineer', 'User', 'Other']), 'requiredMessage' => $defaultErrorMessages['job_role']],
            ['id' => 'position', 'type' => 'select', 'label' => t('kouventa.Position', 'Position'), 'placeholder' => t('kouventa.Choose Your Position', 'Choose Your Position'), 'required' => true, 'isFull' => false, 'isWaPhone' => false, 'isConsent' => false, 'consentText' => '', 'options' => array_map(fn($o) => ['value' => $o, 'label' => t('kouventa.' . $o, $o)], ['President Director', 'C-Level', 'General Manager', 'Manager', 'Supervisor/Team Leader', 'Staff']), 'requiredMessage' => $defaultErrorMessages['position']],
            ['id' => 'consent', 'type' => 'gdpr', 'label' => 'Consent', 'placeholder' => '', 'required' => true, 'isFull' => true, 'isWaPhone' => false, 'isConsent' => true, 'consentText' => app()->getLocale() === 'id' ? t('kouventa.consent_whatsapp-chat', 'Dengan mengirimkan data pribadi Anda pada kolom di atas, PT Helios Informatika Nusantara beserta afiliasinya akan mengumpulkan dan memproses informasi tersebut sesuai dengan <a href="/id/privacy-policy" target="_blank">Kebijakan Privasi</a> PT Helios Informatika Nusantara.') : 'By submitting your personal data in the required fields above, PT Helios Informatika Nusantara and its affiliates collect and proceed with such information. To learn more about our privacy practices, please refer to PT Helios Informatika Nusantara\'s <a href="/privacy-policy" target="_blank">Privacy Policy</a>.', 'options' => [], 'requiredMessage' => $defaultErrorMessages['consent']],
        ];
    }

    $waInitialData = [];
    $waFieldsMeta = [];
    foreach ($waFieldsList as $f) {
        $waInitialData[$f['id']] = $f['isConsent'] ? false : '';
        $waFieldsMeta[] = [
            'id' => $f['id'],
            'label' => $f['label'],
            'type' => $f['type'],
            'required' => $f['required'],
            'isWaPhone' => $f['isWaPhone'],
            'isConsent' => $f['isConsent'],
            'requiredMessage' => $f['requiredMessage'],
        ];
    }

    $waModalConfig = [
        'initialData' => $waInitialData,
        'fieldsMeta' => $waFieldsMeta,
        'submitUrl' => route('forms.submit.ajax', $waForm ? $waForm->slug : 'whatsapp-chat'),
        'formSlug' => $waForm ? $waForm->slug : 'whatsapp-chat',
        'formName' => $waForm ? $waForm->name : 'WhatsApp Chat',
        'waNumber' => function_exists('setting') ? setting('whatsapp_number', '628118496889') : '628118496889',
        'csrfToken' => csrf_token(),
        'sendOtpUrl' => $waSendOtpUrl,
        'verifyOtpUrl' => $waVerifyOtpUrl,
        'messages' => [
            'verifyOtpRequired' => t('kouventa.Please verify your WhatsApp phone number with the OTP code.', 'Please verify your WhatsApp phone number with the OTP code.'),
            'invalidPhone' => t('kouventa.Please enter a valid phone number (min. 10 digits).', 'Please enter a valid phone number (min. 10 digits).'),
            'otpSent' => t('kouventa.OTP sent to your WhatsApp.', 'OTP sent to your WhatsApp.'),
            'otpSendFailed' => t('kouventa.Failed to send OTP.', 'Failed to send OTP.'),
            'otpNetworkError' => t('kouventa.Network error while sending OTP. Please try again.', 'Network error while sending OTP. Please try again.'),
            'otpVerified' => t('kouventa.WhatsApp number verified successfully', 'WhatsApp number verified successfully'),
            'otpInvalid' => t('kouventa.Invalid verification code.', 'Invalid verification code.'),
            'otpVerifyError' => t('kouventa.Network error while verifying OTP.', 'Network error while verifying OTP.'),
            'genericError' => t('kouventa.An error occurred. Please try again.', 'An error occurred. Please try again.'),
            'submitFailed' => t('kouventa.Failed to submit. Please try again.', 'Failed to submit. Please try again.'),
        ],
    ];
@endphp

<style>
.kv-wa-otp-row { display: flex; gap: 8px; align-items: center; width: 100%; }
.kv-wa-otp-input-wrap { position: relative; flex: 1; min-width: 0; }
.kv-wa-otp-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #20BA56; display: inline-flex; pointer-events: none; z-index: 2; }
.kv-wa-otp-input { padding-left: 34px !important; padding-right: 28px !important; }
.kv-wa-otp-input.is-verified { background: #F0FDF4 !important; border-color: #86EFAC !important; color: #15803D !important; }
.kv-wa-otp-badge { position: absolute; right: 9px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; border-radius: 50%; background: #22C55E; color: #FFFFFF; display: inline-flex; align-items: center; justify-content: center; }
.kv-wa-otp-btn { height: 42px; padding: 0 14px; border-radius: 10px; border: 0; background: #071C33; color: #FFFFFF; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; gap: 5px; transition: background 0.2s ease, opacity 0.2s ease; }
.kv-wa-otp-btn:hover:not(:disabled) { background: #0F2D4D; }
.kv-wa-otp-btn.is-verified { background: #DCFCE7; color: #15803D; cursor: default; }
.kv-wa-otp-btn:disabled:not(.is-verified) { opacity: 0.6; cursor: not-allowed; }
.kv-wa-otp-box { margin-top: 8px; padding: 12px; border-radius: 12px; border: 1px solid #D1FAE5; background: #F4FBF7; display: flex; flex-direction: column; gap: 10px; }
.kv-wa-otp-digits { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
.kv-wa-otp-digit { width: 100%; height: 42px; text-align: center; font-size: 18px; font-weight: 800; color: #071C33; border: 1.5px solid #CBD5E1; border-radius: 10px; background: #FFFFFF; outline: none; box-sizing: border-box; }
.kv-wa-otp-digit:focus { border-color: #20BA56; box-shadow: 0 0 0 3px rgba(32, 186, 86, 0.16); }
.kv-wa-otp-confirm { width: 100%; height: 38px; border-radius: 9px; border: 0; background: #20BA56; color: #FFFFFF; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
.kv-wa-otp-confirm:disabled { opacity: 0.6; cursor: not-allowed; }
.kv-wa-otp-verified-pill { margin-top: 6px; padding: 8px 10px; border-radius: 9px; background: #F0FDF4; border: 1px solid #BBF7D0; display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12px; font-weight: 600; color: #15803D; }
.kv-wa-otp-change { background: transparent; border: 0; padding: 0; font-size: 12px; font-weight: 700; color: #475569; text-decoration: underline; cursor: pointer; }
</style>

<script>
window.__kvWaModalCfg = {!! json_encode($waModalConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
</script>

<div x-data="kvWhatsappModal"
     class="kv-wa-widget-container"
     @keydown.escape.window="close()"
     @open-whatsapp-modal.window="open()"
     @open-whatsapp.window="open()">

    <!-- Popup Card Form -->
    <div x-show="waOpen"
         x-ref="waCard"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-6 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-6 scale-95"
         @click.outside="close()"
         id="form-wa"
         class="kv-wa-card"
         role="dialog"
         aria-modal="true"
         aria-labelledby="kv-wa-title">

        <!-- Header -->
        <div class="kv-wa-header">
            <div class="kv-wa-header-title-wrap">
                <div class="kv-wa-header-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="#FFFFFF">
                        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.59 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.01L7.55 18.83L4.44 19.65L5.27 16.62L5.07 16.3C4.24 14.98 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.69C7.02 10.9 7.9 12.06 8.02 12.22C8.15 12.39 9.75 14.86 12.21 15.92C12.8 16.17 13.25 16.33 13.61 16.44C14.2 16.63 14.74 16.6 15.17 16.54C15.64 16.47 16.63 15.94 16.84 15.36C17.04 14.78 17.04 14.28 16.98 14.18C16.92 14.07 16.76 14.01 16.51 13.89C16.27 13.76 15.06 13.17 14.84 13.08C14.61 13 14.45 12.96 14.29 13.21C14.12 13.46 13.65 14.01 13.5 14.18C13.36 14.34 13.22 14.36 12.97 14.24C12.73 14.12 11.95 13.86 11.02 13.03C10.29 12.38 9.8 11.58 9.66 11.34C9.52 11.09 9.64 10.96 9.77 10.83C9.88 10.72 10.02 10.54 10.14 10.39C10.26 10.25 10.3 10.15 10.38 9.98C10.46 9.82 10.42 9.68 10.36 9.55C10.3 9.43 9.82 8.24 9.61 7.75C9.42 7.28 9.21 7.34 9.06 7.33C8.91 7.33 8.73 7.33 8.53 7.33Z"/>
                    </svg>
                </div>
                <h3 id="kv-wa-title" class="kv-wa-header-title">{{ t('kouventa.Start a Conversation', 'Start a Conversation') }}</h3>
            </div>
            <button type="button" @click="close()" class="kv-wa-close-btn" aria-label="Close dialog">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Body Form -->
        <div class="kv-wa-body">
            <!-- Success State -->
            <div x-show="success" class="kv-wa-success-state elementor-message-success" style="display: none;">
                <div class="kv-wa-success-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <h4 style="margin: 0; font-size: 18px; font-weight: 800; color: #071C33">{{ t('kouventa.Connecting to WhatsApp...', 'Connecting to WhatsApp...') }}</h4>
                <p style="margin: 0; font-size: 13px; color: #4A5866; max-width: 260px">
                    {{ t('kouventa.Thank you! We are opening a WhatsApp conversation with our solution specialist.', 'Thank you! We are opening a WhatsApp conversation with our solution specialist.') }}
                </p>
            </div>

            <!-- Active Form -->
            <form x-show="!success" @submit.prevent="submitForm()" novalidate>
                <div x-show="errorMessage" class="kv-wa-alert-error" x-text="errorMessage" style="margin-bottom: 12px; display: none;"></div>

                <div class="kv-wa-form-grid">
                    @foreach($waFieldsList as $f)
                        @php $fieldId = $f['id']; @endphp
                        <div class="kv-wa-field-group {{ $f['isFull'] ? 'is-full' : '' }}">
                            @if(!in_array($f['type'], ['gdpr', 'terms'], true))
                                <label for="wa-{{ $fieldId }}" class="kv-wa-label">
                                    <span>{{ $f['label'] }}</span>
                                    @if($f['required'])
                                        <span class="kv-wa-req" aria-hidden="true">*</span>
                                    @endif
                                </label>
                            @endif

                            @if($f['type'] === 'select')
                                <select id="wa-{{ $fieldId }}"
                                        x-model="formData['{{ $fieldId }}']"
                                        @change="clearError('{{ $fieldId }}')"
                                        class="kv-wa-select"
                                        :class="{ 'has-error': errors['{{ $fieldId }}'] }">
                                    <option value="">{{ $f['placeholder'] ?: t('kouventa.Select an option', 'Select an option') }}</option>
                                    @foreach($f['options'] as $opt)
                                        <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                                    @endforeach
                                </select>
                            @elseif($f['type'] === 'textarea')
                                <textarea id="wa-{{ $fieldId }}"
                                          rows="3"
                                          x-model="formData['{{ $fieldId }}']"
                                          @input="clearError('{{ $fieldId }}')"
                                          placeholder="{{ $f['placeholder'] }}"
                                          class="kv-wa-input"
                                          style="height: auto; min-height: 82px; padding-top: 10px; padding-bottom: 10px; resize: vertical;"
                                          :class="{ 'has-error': errors['{{ $fieldId }}'] }"></textarea>
                            @elseif(in_array($f['type'], ['gdpr', 'terms'], true))
                                <div class="kv-wa-consent">
                                    <input id="wa-{{ $fieldId }}"
                                           type="checkbox"
                                           x-model="formData['{{ $fieldId }}']"
                                           @change="clearError('{{ $fieldId }}')"
                                           class="kv-wa-checkbox"
                                           :class="{ 'has-error': errors['{{ $fieldId }}'] }">
                                    <label for="wa-{{ $fieldId }}" class="kv-wa-consent-text">
                                        {!! $f['consentText'] !!}
                                    </label>
                                </div>
                            @elseif($f['type'] === 'checkbox')
                                <div class="kv-wa-consent">
                                    <input id="wa-{{ $fieldId }}"
                                           type="checkbox"
                                           x-model="formData['{{ $fieldId }}']"
                                           @change="clearError('{{ $fieldId }}')"
                                           class="kv-wa-checkbox"
                                           :class="{ 'has-error': errors['{{ $fieldId }}'] }">
                                    <label for="wa-{{ $fieldId }}" class="kv-wa-consent-text">
                                        {{ $f['label'] }}
                                    </label>
                                </div>
                            @elseif($f['isWaPhone'])
                                <div class="kv-wa-otp-row">
                                    <div class="kv-wa-otp-input-wrap">
                                        <span class="kv-wa-otp-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.23 8.23 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.42 0-2.82-.37-4.06-1.07l-.29-.17-3.12.82.83-3.04-.19-.3a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.23 8.24-8.23"/>
                                            </svg>
                                        </span>
                                        <input id="wa-{{ $fieldId }}"
                                               type="tel"
                                               x-model="formData['{{ $fieldId }}']"
                                               :readonly="waOtp.isVerified"
                                               @input="onWaPhoneInput('{{ $fieldId }}', $event)"
                                               placeholder="{{ $f['placeholder'] }}"
                                               class="kv-wa-input kv-wa-otp-input"
                                               :class="{ 'has-error': errors['{{ $fieldId }}'], 'is-verified': waOtp.isVerified }">
                                        <template x-if="waOtp.isVerified">
                                            <span class="kv-wa-otp-badge" aria-hidden="true">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                                            </span>
                                        </template>
                                    </div>
                                    <button type="button"
                                            @click="sendWaOtp('{{ $fieldId }}')"
                                            :disabled="waOtp.loading || waOtp.cooldown > 0 || waOtp.isVerified"
                                            class="kv-wa-otp-btn"
                                            :class="{ 'is-verified': waOtp.isVerified }">
                                        <template x-if="waOtp.isVerified">
                                            <span>{{ t('kouventa.Verified', 'Verified') }}</span>
                                        </template>
                                        <template x-if="!waOtp.isVerified && waOtp.loading">
                                            <span>{{ t('kouventa.Sending...', 'Sending...') }}</span>
                                        </template>
                                        <template x-if="!waOtp.isVerified && !waOtp.loading && waOtp.cooldown > 0">
                                            <span x-text="waOtp.cooldown + 's'"></span>
                                        </template>
                                        <template x-if="!waOtp.isVerified && !waOtp.loading && waOtp.cooldown === 0">
                                            <span x-text="waOtp.showInput ? '{{ t('kouventa.Resend', 'Resend') }}' : '{{ t('kouventa.Verify', 'Verify') }}'"></span>
                                        </template>
                                    </button>
                                </div>

                                <div x-show="waOtp.showInput && !waOtp.isVerified" x-cloak class="kv-wa-otp-box">
                                    <div style="font-size: 12px; font-weight: 700; color: #071C33;">
                                        {{ t('kouventa.Verification Code', 'Verification Code') }} — <span style="font-weight: 500; color: #4A5866;">{{ t('kouventa.Enter 4-digit code sent to', 'Enter 4-digit code sent to') }} <strong x-text="formData['{{ $fieldId }}']"></strong></span>
                                    </div>
                                    <div class="kv-wa-otp-digits" @paste="handleWaOtpPaste('{{ $fieldId }}', $event)">
                                        <template x-for="(digit, idx) in waOtp.digits" :key="idx">
                                            <input type="text"
                                                   inputmode="numeric"
                                                   pattern="[0-9]*"
                                                   maxlength="1"
                                                   :id="'kv-modal-otp-' + idx"
                                                   :value="waOtp.digits[idx]"
                                                   @input="handleWaOtpDigitInput('{{ $fieldId }}', idx, $event)"
                                                   @keydown="handleWaOtpKeydown(idx, $event)"
                                                   @focus="$event.target.select()"
                                                   autocomplete="one-time-code"
                                                   class="kv-wa-otp-digit">
                                        </template>
                                    </div>
                                    <button type="button"
                                            @click="verifyWaOtp('{{ $fieldId }}')"
                                            :disabled="waOtp.verifying || waOtp.digits.join('').length < 4"
                                            class="kv-wa-otp-confirm">
                                        <span x-show="!waOtp.verifying">{{ t('kouventa.Confirm OTP', 'Confirm OTP') }}</span>
                                        <span x-show="waOtp.verifying">{{ t('kouventa.Verifying...', 'Verifying...') }}</span>
                                    </button>
                                    <div x-show="waOtp.error" x-cloak style="font-size: 11.5px; font-weight: 600; color: #DC2626;" x-text="waOtp.error"></div>
                                    <div x-show="!waOtp.error && waOtp.info" x-cloak style="font-size: 11.5px; font-weight: 600; color: #15803D;" x-text="waOtp.info"></div>
                                </div>

                                <div x-show="waOtp.isVerified" x-cloak class="kv-wa-otp-verified-pill">
                                    <span>{{ t('kouventa.WhatsApp number verified successfully', 'WhatsApp number verified successfully') }}</span>
                                    <button type="button" @click="resetWaOtp()" class="kv-wa-otp-change">{{ t('kouventa.Change number', 'Change number') }}</button>
                                </div>
                            @else
                                <input id="wa-{{ $fieldId }}"
                                       type="{{ $f['type'] === 'email' ? 'email' : ($f['type'] === 'tel' ? 'tel' : 'text') }}"
                                       x-model="formData['{{ $fieldId }}']"
                                       @input="clearError('{{ $fieldId }}')"
                                       placeholder="{{ $f['placeholder'] }}"
                                       class="kv-wa-input"
                                       :class="{ 'has-error': errors['{{ $fieldId }}'] }">
                            @endif

                            <template x-if="errors['{{ $fieldId }}']">
                                <span class="kv-wa-field-error" x-text="errors['{{ $fieldId }}']"></span>
                            </template>
                        </div>
                    @endforeach

                    <div class="kv-wa-field-group is-full" style="padding-top: 6px">
                        <button type="submit" class="kv-wa-btn-send" :disabled="loading">
                            <span x-show="!loading">{{ $waForm ? ($waForm->submit_button_text ?: t('kouventa.Send', 'Send')) : t('kouventa.Send', 'Send') }}</span>
                            <span x-show="loading" style="display: none; align-items: center; gap: 8px">
                                <svg class="animate-spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                                </svg>
                                <span>{{ t('kouventa.Sending...', 'Sending...') }}</span>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Sticky Floating WhatsApp Trigger Button -->
    <button type="button"
            @click="toggle()"
            class="kv-wa-sticky"
            aria-label="Chat on WhatsApp"
            :aria-expanded="waOpen.toString()">
        <span class="kv-wa-icon-wrap">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.59 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.01L7.55 18.83L4.44 19.65L5.27 16.62L5.07 16.3C4.24 14.98 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.69C7.02 10.9 7.9 12.06 8.02 12.22C8.15 12.39 9.75 14.86 12.21 15.92C12.8 16.17 13.25 16.33 13.61 16.44C14.2 16.63 14.74 16.6 15.17 16.54C15.64 16.47 16.63 15.94 16.84 15.36C17.04 14.78 17.04 14.28 16.98 14.18C16.92 14.07 16.76 14.01 16.51 13.89C16.27 13.76 15.06 13.17 14.84 13.08C14.61 13 14.45 12.96 14.29 13.21C14.12 13.46 13.65 14.01 13.5 14.18C13.36 14.34 13.22 14.36 12.97 14.24C12.73 14.12 11.95 13.86 11.02 13.03C10.29 12.38 9.8 11.58 9.66 11.34C9.52 11.09 9.64 10.96 9.77 10.83C9.88 10.72 10.02 10.54 10.14 10.39C10.26 10.25 10.3 10.15 10.38 9.98C10.46 9.82 10.42 9.68 10.36 9.55C10.3 9.43 9.82 8.24 9.61 7.75C9.42 7.28 9.21 7.34 9.06 7.33C8.91 7.33 8.73 7.33 8.53 7.33Z"/>
            </svg>
            <span class="kv-wa-ping"></span>
        </span>
        <span class="kv-wa-text">{{ t('kouventa.Chat on WhatsApp', 'Chat on WhatsApp') }}</span>
    </button>
</div>

<script>
(function() {
    function registerKvWhatsappModal() {
        const cfg = window.__kvWaModalCfg || {};
        Alpine.data('kvWhatsappModal', () => ({
            waOpen: false,
            loading: false,
            success: false,
            errorMessage: '',
            errors: {},
            fieldsMeta: cfg.fieldsMeta || [],
            formData: { ...(cfg.initialData || {}) },
            waOtp: {
                isVerified: false,
                token: '',
                verifiedPhone: '',
                showInput: false,
                digits: ['', '', '', ''],
                loading: false,
                verifying: false,
                cooldown: 0,
                timer: null,
                error: '',
                info: '',
            },

            getCsrfToken() {
                const xsrfCookie = (document.cookie.match(/(^|; )XSRF-TOKEN=([^;]*)/) || [])[2];
                if (xsrfCookie) return decodeURIComponent(xsrfCookie);
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag && metaTag.getAttribute('content')) return metaTag.getAttribute('content');
                return cfg.csrfToken || '';
            },

            clearError(fieldId) {
                if (this.errors[fieldId]) {
                    delete this.errors[fieldId];
                }
            },

            toggle() {
                this.waOpen = !this.waOpen;
                if (this.waOpen) this.focusFirst();
            },

            open() {
                this.waOpen = true;
                this.focusFirst();
            },

            close() {
                this.waOpen = false;
            },

            focusFirst() {
                this.errorMessage = '';
                this.errors = {};
                this.$nextTick(() => {
                    const firstInput = this.$refs.waCard?.querySelector('input:not([type=hidden])');
                    if (firstInput) firstInput.focus();
                });
            },

            onWaPhoneInput(fieldId, e) {
                this.clearError(fieldId);
                this.waOtp.error = '';
                this.formData[fieldId] = (e.target.value || '').replace(/[^0-9+() \-]/g, '');
            },

            startWaCooldown(sec) {
                this.waOtp.cooldown = sec;
                if (this.waOtp.timer) clearInterval(this.waOtp.timer);
                this.waOtp.timer = setInterval(() => {
                    this.waOtp.cooldown--;
                    if (this.waOtp.cooldown <= 0) {
                        clearInterval(this.waOtp.timer);
                        this.waOtp.cooldown = 0;
                    }
                }, 1000);
            },

            async sendWaOtp(fieldId) {
                this.waOtp.error = '';
                this.waOtp.info = '';
                const raw = String(this.formData[fieldId] || '').trim();
                if (!raw || raw.replace(/\D/g, '').length < 9) {
                    this.waOtp.error = cfg.messages.invalidPhone;
                    this.errors[fieldId] = cfg.messages.invalidPhone;
                    return;
                }
                if (!cfg.sendOtpUrl) return;

                this.waOtp.loading = true;
                try {
                    const res = await fetch(cfg.sendOtpUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            phone: raw,
                            name: this.formData.name || this.formData.full_name || 'Customer',
                        }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.waOtp.showInput = true;
                        this.waOtp.digits = ['', '', '', ''];
                        this.waOtp.info = data.message || cfg.messages.otpSent;
                        this.startWaCooldown(data.cooldown || 60);
                        setTimeout(() => {
                            const first = document.getElementById('kv-modal-otp-0');
                            if (first) first.focus();
                        }, 120);
                    } else {
                        this.waOtp.error = data.message || cfg.messages.otpSendFailed;
                        this.errors[fieldId] = this.waOtp.error;
                    }
                } catch (err) {
                    this.waOtp.error = cfg.messages.otpNetworkError;
                } finally {
                    this.waOtp.loading = false;
                }
            },

            handleWaOtpDigitInput(fieldId, idx, event) {
                const raw = event.target.value || '';
                const digitsOnly = raw.replace(/[^0-9]/g, '');
                if (!digitsOnly) {
                    this.waOtp.digits[idx] = '';
                    event.target.value = '';
                    return;
                }
                if (digitsOnly.length > 1) {
                    const arr = digitsOnly.slice(0, 4).split('');
                    for (let i = 0; i < 4; i++) {
                        this.waOtp.digits[i] = arr[i] || '';
                        const el = document.getElementById('kv-modal-otp-' + i);
                        if (el) el.value = this.waOtp.digits[i];
                    }
                    const nextEl = document.getElementById('kv-modal-otp-' + Math.min(arr.length, 3));
                    if (nextEl) nextEl.focus();
                    if (arr.length === 4) this.verifyWaOtp(fieldId);
                    return;
                }
                this.waOtp.digits[idx] = digitsOnly[0];
                event.target.value = digitsOnly[0];
                if (idx < 3) {
                    const nextInput = document.getElementById('kv-modal-otp-' + (idx + 1));
                    if (nextInput) nextInput.focus();
                } else if (this.waOtp.digits.join('').length === 4) {
                    this.verifyWaOtp(fieldId);
                }
            },

            handleWaOtpKeydown(idx, event) {
                if (event.key === 'Backspace' && !this.waOtp.digits[idx] && idx > 0) {
                    const prev = document.getElementById('kv-modal-otp-' + (idx - 1));
                    if (prev) prev.focus();
                } else if (event.key === 'ArrowLeft' && idx > 0) {
                    const prev = document.getElementById('kv-modal-otp-' + (idx - 1));
                    if (prev) { prev.focus(); event.preventDefault(); }
                } else if (event.key === 'ArrowRight' && idx < 3) {
                    const next = document.getElementById('kv-modal-otp-' + (idx + 1));
                    if (next) { next.focus(); event.preventDefault(); }
                }
            },

            handleWaOtpPaste(fieldId, event) {
                event.preventDefault();
                const pasteData = (event.clipboardData || window.clipboardData).getData('text') || '';
                const cleanDigits = pasteData.replace(/[^0-9]/g, '').slice(0, 4);
                if (!cleanDigits) return;
                for (let i = 0; i < 4; i++) {
                    this.waOtp.digits[i] = cleanDigits[i] || '';
                    const el = document.getElementById('kv-modal-otp-' + i);
                    if (el) el.value = this.waOtp.digits[i];
                }
                if (cleanDigits.length === 4) this.verifyWaOtp(fieldId);
            },

            async verifyWaOtp(fieldId) {
                const otpCode = this.waOtp.digits.join('');
                if (otpCode.length < 4 || this.waOtp.verifying || !cfg.verifyOtpUrl) return;
                this.waOtp.error = '';
                this.waOtp.info = '';
                this.waOtp.verifying = true;
                try {
                    const res = await fetch(cfg.verifyOtpUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            phone: this.formData[fieldId],
                            otp: otpCode,
                        }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.waOtp.token = data.token;
                        this.waOtp.verifiedPhone = data.phone;
                        this.waOtp.isVerified = true;
                        this.waOtp.showInput = false;
                        this.waOtp.info = data.message || cfg.messages.otpVerified;
                        this.clearError(fieldId);
                        if (this.waOtp.timer) clearInterval(this.waOtp.timer);
                    } else {
                        this.waOtp.error = data.message || cfg.messages.otpInvalid;
                        this.waOtp.digits = ['', '', '', ''];
                        for (let i = 0; i < 4; i++) {
                            const el = document.getElementById('kv-modal-otp-' + i);
                            if (el) el.value = '';
                        }
                    }
                } catch (err) {
                    this.waOtp.error = cfg.messages.otpVerifyError;
                } finally {
                    this.waOtp.verifying = false;
                }
            },

            resetWaOtp() {
                if (this.waOtp.timer) clearInterval(this.waOtp.timer);
                this.waOtp.isVerified = false;
                this.waOtp.token = '';
                this.waOtp.verifiedPhone = '';
                this.waOtp.showInput = false;
                this.waOtp.digits = ['', '', '', ''];
                this.waOtp.cooldown = 0;
                this.waOtp.error = '';
                this.waOtp.info = '';
            },

            async submitForm() {
                this.errorMessage = '';
                this.errors = {};

                for (const f of this.fieldsMeta) {
                    const val = this.formData[f.id];
                    const empty = typeof val === 'boolean' ? !val : (!val || !String(val).trim());
                    if (f.required && empty) {
                        this.errors[f.id] = f.requiredMessage;
                    } else if (f.isWaPhone && !empty && !this.waOtp.isVerified) {
                        this.errors[f.id] = cfg.messages.verifyOtpRequired;
                    }
                }

                if (Object.keys(this.errors).length > 0) {
                    return;
                }

                this.loading = true;
                try {
                    const payload = new FormData();
                    payload.append('_token', this.getCsrfToken());
                    for (const f of this.fieldsMeta) {
                        const val = this.formData[f.id];
                        payload.append(f.id, typeof val === 'boolean' ? (val ? '1' : '') : (val ?? ''));
                    }
                    if (this.waOtp.token) {
                        payload.append('_wa_verification_token', this.waOtp.token);
                        payload.append('_wa_verified_phone', this.waOtp.verifiedPhone);
                    }
                    payload.append('_submission_page', window.location.href.split('?')[0]);
                    if (typeof window.getCmsAttribution === 'function') {
                        payload.append('_attribution', JSON.stringify(window.getCmsAttribution()));
                    } else {
                        const attrMatch = document.cookie.match(/(?:^| )cms_attribution=([^;]+)/);
                        if (attrMatch) {
                            try { payload.append('_attribution', decodeURIComponent(attrMatch[1])); } catch (e) {}
                        }
                    }

                    const response = await fetch(cfg.submitUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: payload,
                    });
                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        if (data.errors) {
                            for (const [key, msgs] of Object.entries(data.errors)) {
                                this.errors[key] = Array.isArray(msgs) ? msgs[0] : msgs;
                            }
                        } else {
                            this.errorMessage = data.message || cfg.messages.genericError;
                        }
                        this.loading = false;
                        return;
                    }

                    this.success = true;
                    this.loading = false;

                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        event: 'kouventa_form_submitted',
                        form_slug: cfg.formSlug,
                        form_name: cfg.formName,
                        entry_id: data.entry_id || null,
                    });
                    if (typeof window.fbq === 'function') {
                        window.fbq('track', 'Lead', { content_name: cfg.formName });
                    }

                    const msgLines = this.fieldsMeta
                        .filter((f) => !f.isConsent && this.formData[f.id])
                        .map((f) => `*${f.label}:* ${this.formData[f.id]}`);
                    const msg = `Halo Kouventa,\nSaya ingin memulai percakapan.\n\n${msgLines.join('\n')}`;
                    const waUrl = `https://wa.me/${cfg.waNumber}?text=${encodeURIComponent(msg)}`;

                    setTimeout(() => {
                        window.open(waUrl, '_blank', 'noopener,noreferrer');
                    }, 600);

                    setTimeout(() => {
                        this.waOpen = false;
                        this.success = false;
                        this.formData = { ...(cfg.initialData || {}) };
                        this.resetWaOtp();
                    }, 3000);
                } catch (err) {
                    console.error('WhatsApp form submit error:', err);
                    this.errorMessage = cfg.messages.submitFailed;
                    this.loading = false;
                }
            },
        }));
    }

    if (window.Alpine) {
        registerKvWhatsappModal();
    } else {
        document.addEventListener('alpine:init', registerKvWhatsappModal);
    }
})();

window.openWhatsAppModal = function() {
    window.dispatchEvent(new CustomEvent('open-whatsapp-modal'));
};

document.addEventListener('click', function(e) {
    var trigger = e.target.closest('[data-open-whatsapp], a[href="#whatsapp"]');
    if (trigger) {
        e.preventDefault();
        window.openWhatsAppModal();
    }
});

if (window.location.hash === '#whatsapp') {
    setTimeout(function() {
        window.openWhatsAppModal();
    }, 400);
}
</script>
