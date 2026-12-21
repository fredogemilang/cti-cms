{{--
    Bootstrap Form Partial — Reusable Form Builder renderer for the iCCom theme.
    Supports 'flushed' (Join Membership) and 'boxed' (Partnership Inquiry) variants,
    Livewire domicile selector, GDPR consent checkbox, Alpine validation, honeypot, and captcha.

    Usage:
      @include('iccom::partials.bootstrap-form', ['form' => $membershipForm, 'variant' => 'flushed'])
      @include('iccom::partials.bootstrap-form', ['form' => $partnerForm, 'variant' => 'boxed'])
--}}
@php
    $variant = $variant ?? 'flushed';
    $isFlushed = $variant === 'flushed';
    $locale = app()->getLocale();
    $captchaProvider = $form->spam_protection['captcha_provider'] ?? 'none';
    $honeypot = (bool) ($form->spam_protection['honeypot'] ?? false);

    $inputClass = $isFlushed ? 'form-control form-control-flushed' : 'form-control';
    $selectClass = $isFlushed ? 'form-select form-control-flushed' : 'form-select';
    $labelClass = $isFlushed ? 'form-label fw-bold small' : 'form-label fw-bold';
    $submitWrapperClass = $submitWrapperClass ?? ($isFlushed ? 'col-12 text-center mt-5' : 'col-12 text-center mt-4');
    $submitButtonClass = $submitButtonClass ?? ($isFlushed
        ? 'btn btn-cta btn-warning text-white fw-bold rounded-pill px-5 py-2 shadow'
        : 'btn btn-warning btn-cta text-white rounded-pill px-5 py-3 fw-bold shadow');

    $fieldConfig = $form->fields->map(fn ($f) => [
        'field_id' => $f->field_id,
        'label' => $f->localizedLabel(),
        'type' => $f->type,
        'is_required' => (bool) $f->is_required,
    ])->values()->toArray();
@endphp

@once
    <style>
        .form-control-flushed.is-invalid,
        .form-select.is-invalid {
            border-bottom-color: #EF4444 !important;
        }
    </style>
    <script>
        window.iccomBootstrapForm = function (fields) {
            return {
                fields: fields,
                errors: {},
                validate() {
                    this.errors = {};
                    let isValid = true;

                    for (const field of this.fields) {
                        const fieldId = field.field_id;
                        if (['section', 'divider', 'html', 'hidden'].includes(field.type)) {
                            continue;
                        }

                        if (field.type === 'gdpr' || field.type === 'terms') {
                            const checkbox = this.$el.querySelector(`[name="${fieldId}"]`);
                            if (field.is_required && (!checkbox || !checkbox.checked)) {
                                this.errors[fieldId] = `You must accept the ${field.label}.`;
                                isValid = false;
                            }
                            continue;
                        }

                        if (field.type === 'domicile') {
                            const domVal = (this.$el.querySelector(`[name="${fieldId}"]`)?.value || '').trim();
                            if (field.is_required && !domVal) {
                                this.errors[fieldId] = `${field.label} is required.`;
                                isValid = false;
                            } else if (domVal === 'Other') {
                                const otherVal = (this.$el.querySelector(`[name="${fieldId}_other"]`)?.value || '').trim();
                                if (!otherVal) {
                                    this.errors[fieldId] = `Please specify your ${field.label.toLowerCase()}.`;
                                    isValid = false;
                                }
                            }
                            continue;
                        }

                        if (field.type === 'checkbox') {
                            const checkboxes = this.$el.querySelectorAll(`[name="${fieldId}"], [name="${fieldId}[]"]`);
                            const anyChecked = Array.from(checkboxes).some((cb) => cb.checked);
                            if (field.is_required && !anyChecked) {
                                this.errors[fieldId] = `${field.label} is required.`;
                                isValid = false;
                            }
                            continue;
                        }

                        if (field.type === 'radio') {
                            const checked = this.$el.querySelector(`[name="${fieldId}"]:checked`);
                            if (field.is_required && !checked) {
                                this.errors[fieldId] = `${field.label} is required.`;
                                isValid = false;
                            }
                            continue;
                        }

                        const input = this.$el.querySelector(`[name="${fieldId}"]`);
                        const val = (input?.value || '').trim();

                        if (field.is_required && !val) {
                            this.errors[fieldId] = `${field.label} is required.`;
                            isValid = false;
                            continue;
                        }

                        if (!val) {
                            continue;
                        }

                        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                            this.errors[fieldId] = 'Please enter a valid email address.';
                            isValid = false;
                        }

                        if (field.type === 'tel') {
                            const cleanPhone = val.replace(/\D/g, '');
                            if (cleanPhone.length < 9 || cleanPhone.length > 13) {
                                this.errors[fieldId] = `${field.label} must be between 9 and 13 digits.`;
                                isValid = false;
                            }
                        }

                        if (fieldId === 'linkedin' && !/^(https?:\/\/)?(www\.)?linkedin\.com\/.*$/i.test(val)) {
                            this.errors[fieldId] = 'LinkedIn account must be a valid LinkedIn URL.';
                            isValid = false;
                        }
                    }

                    return isValid;
                },
                clearError(name) {
                    if (!name) {
                        return;
                    }
                    const baseName = name.replace(/\[\]$/, '').replace(/_other$/, '');
                    if (this.errors[name]) {
                        delete this.errors[name];
                    }
                    if (this.errors[baseName]) {
                        delete this.errors[baseName];
                    }
                }
            };
        };
    </script>
@endonce

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success') || session('form_success_message'))
    <div class="alert alert-success text-center mb-4">
        <i class="material-icons align-middle me-1">check_circle</i>
        {{ session('success') ?? session('form_success_message') }}
    </div>
@endif

<form
    id="form-{{ $form->slug }}"
    action="{{ route('forms.submit', $form->slug) }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="iccomBootstrapForm({{ json_encode($fieldConfig) }})"
    @submit="if (!validate()) { $event.preventDefault(); $event.stopPropagation(); return false; }"
    @input="clearError($event.target.name)"
    @change="clearError($event.target.name)"
    novalidate
>
    @csrf
    <input type="hidden" name="_submission_page" value="{{ url()->current() }}">

    @if ($honeypot)
        <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>
    @endif

    <div class="row g-4">
        @foreach ($form->fields as $field)
            @php
                $widthClass = match ($field->column_width) {
                    'half' => 'col-md-6',
                    'third' => 'col-md-4',
                    'quarter' => 'col-md-3',
                    default => 'col-12',
                };
                $fieldUid = $form->slug . '_' . $field->field_id;
                $label = $field->localizedLabel();
                $placeholder = $field->localizedPlaceholder();
                $hasError = $errors->has($field->field_id) || $errors->has($field->field_id . '_other');
            @endphp

            <div class="{{ $widthClass }}" data-field-id="{{ $field->field_id }}">
                @switch($field->type)
                    @case('hidden')
                        <input type="hidden" name="{{ $field->field_id }}" id="{{ $fieldUid }}" value="{{ old($field->field_id, $field->default_value) }}">
                        @break

                    @case('divider')
                        <hr class="my-2">
                        @break

                    @case('section')
                        <div class="pt-2 border-bottom pb-2">
                            <h5 class="fw-bold mb-1">{{ $label }}</h5>
                            @if ($field->localizedHelpText())
                                <p class="text-muted small mb-0">{{ $field->localizedHelpText() }}</p>
                            @endif
                        </div>
                        @break

                    @case('html')
                        @if (filled($field->default_value))
                            {!! $field->default_value !!}
                        @endif
                        @break

                    @case('domicile')
                        <label class="{{ $labelClass }}">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        @livewire('domicile-select', [
                            'fieldName' => $field->field_id,
                            'oldValue' => old($field->field_id),
                            'oldOtherValue' => old($field->field_id . '_other'),
                            'hasError' => $hasError,
                            'errorMessage' => $errors->first($field->field_id) ?: $errors->first($field->field_id . '_other'),
                        ], key('domicile-' . $fieldUid))
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('gdpr')
                    @case('terms')
                        @php
                            $consentText = $field->type === 'gdpr'
                                ? ($field->translations[$locale]['consent_text'] ?? $field->advanced_settings['consent_text'] ?? $field->advanced_settings['privacy_content'] ?? 'I consent to having my personal data processed.')
                                : ($field->translations[$locale]['terms_text'] ?? $field->advanced_settings['terms_text'] ?? 'I agree to the Terms & Conditions.');
                        @endphp
                        <div class="form-check d-flex align-items-start gap-2 my-1">
                            <input
                                type="checkbox"
                                name="{{ $field->field_id }}"
                                id="{{ $fieldUid }}"
                                value="1"
                                class="form-check-input mt-1 @if($hasError) is-invalid @endif"
                                :class="errors['{{ $field->field_id }}'] ? 'is-invalid' : ''"
                                {{ old($field->field_id) ? 'checked' : '' }}
                                @if ($field->is_required) required @endif
                            >
                            <label class="form-check-label small text-muted" for="{{ $fieldUid }}" style="cursor:pointer;line-height:1.5;">
                                {!! $consentText !!} @if ($field->is_required)<span class="text-danger">*</span>@endif
                            </label>
                        </div>
                        @error($field->field_id)
                            <div class="text-danger small mt-1" style="font-size:0.75rem;">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('select')
                        <label class="{{ $labelClass }}" for="{{ $fieldUid }}">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        <select
                            name="{{ $field->field_id }}"
                            id="{{ $fieldUid }}"
                            class="{{ $selectClass }} @if($hasError) is-invalid @endif"
                            :class="errors['{{ $field->field_id }}'] ? 'is-invalid' : ''"
                            @if ($field->is_required) required @endif
                        >
                            @if ($placeholder)
                                <option value="">{{ $placeholder }}</option>
                            @endif
                            @foreach (($field->translations[$locale]['options'] ?? $field->options ?? []) as $option)
                                @php
                                    $optVal = is_array($option) ? ($option['value'] ?? '') : $option;
                                    $optLabel = is_array($option) ? ($option['label'] ?? $optVal) : $option;
                                @endphp
                                <option value="{{ $optVal }}" {{ old($field->field_id, $field->default_value) == $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                        @error($field->field_id)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('textarea')
                        <label class="{{ $labelClass }}" for="{{ $fieldUid }}">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        <textarea
                            name="{{ $field->field_id }}"
                            id="{{ $fieldUid }}"
                            rows="{{ $field->advanced_settings['rows'] ?? 5 }}"
                            class="{{ $inputClass }} @if($hasError) is-invalid @endif"
                            :class="errors['{{ $field->field_id }}'] ? 'is-invalid' : ''"
                            placeholder="{{ $placeholder }}"
                            @if ($field->is_required) required @endif
                        >{{ old($field->field_id, $field->default_value) }}</textarea>
                        @error($field->field_id)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('radio')
                        <label class="{{ $labelClass }} d-block">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        @foreach (($field->translations[$locale]['options'] ?? $field->options ?? []) as $index => $option)
                            @php
                                $optVal = is_array($option) ? ($option['value'] ?? '') : $option;
                                $optLabel = is_array($option) ? ($option['label'] ?? $optVal) : $option;
                            @endphp
                            <div class="form-check">
                                <input
                                    type="radio"
                                    name="{{ $field->field_id }}"
                                    id="{{ $fieldUid . '_' . $index }}"
                                    value="{{ $optVal }}"
                                    class="form-check-input"
                                    {{ old($field->field_id, $field->default_value) == $optVal ? 'checked' : '' }}
                                    @if ($field->is_required) required @endif
                                >
                                <label class="form-check-label" for="{{ $fieldUid . '_' . $index }}">{{ $optLabel }}</label>
                            </div>
                        @endforeach
                        @error($field->field_id)
                            <div class="text-danger small mt-1" style="font-size:0.75rem;">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('checkbox')
                        <label class="{{ $labelClass }} d-block">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        @php $oldValues = (array) old($field->field_id, []); @endphp
                        @foreach (($field->translations[$locale]['options'] ?? $field->options ?? []) as $index => $option)
                            @php
                                $optVal = is_array($option) ? ($option['value'] ?? '') : $option;
                                $optLabel = is_array($option) ? ($option['label'] ?? $optVal) : $option;
                            @endphp
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    name="{{ $field->field_id }}[]"
                                    id="{{ $fieldUid . '_' . $index }}"
                                    value="{{ $optVal }}"
                                    class="form-check-input"
                                    {{ in_array($optVal, $oldValues, false) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="{{ $fieldUid . '_' . $index }}">{{ $optLabel }}</label>
                            </div>
                        @endforeach
                        @error($field->field_id)
                            <div class="text-danger small mt-1" style="font-size:0.75rem;">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @case('file')
                    @case('image')
                        <label class="{{ $labelClass }}" for="{{ $fieldUid }}">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        <input
                            type="file"
                            name="{{ $field->field_id }}"
                            id="{{ $fieldUid }}"
                            class="{{ $inputClass }} @if($hasError) is-invalid @endif"
                            @if ($field->type === 'image') accept="image/*" @endif
                            @if ($field->is_required) required @endif
                        >
                        @error($field->field_id)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                        @break

                    @default
                        <label class="{{ $labelClass }}" for="{{ $fieldUid }}">{{ $label }}@if($isFlushed):@endif @if ($field->is_required)<span class="text-danger">*</span>@endif</label>
                        <input
                            type="{{ in_array($field->type, ['email', 'number', 'tel', 'url', 'date', 'time', 'password']) ? $field->type : 'text' }}"
                            name="{{ $field->field_id }}"
                            id="{{ $fieldUid }}"
                            class="{{ $inputClass }} @if($hasError) is-invalid @endif"
                            :class="errors['{{ $field->field_id }}'] ? 'is-invalid' : ''"
                            placeholder="{{ $placeholder }}"
                            value="{{ old($field->field_id, $field->default_value) }}"
                            @if ($field->is_required) required @endif
                        >
                        @error($field->field_id)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <template x-if="errors['{{ $field->field_id }}']">
                            <div class="text-danger small mt-1" style="font-size:0.75rem;" x-text="errors['{{ $field->field_id }}']"></div>
                        </template>
                @endswitch

                @if ($field->localizedHelpText() && ! in_array($field->type, ['section', 'divider', 'html', 'hidden']))
                    <div class="form-text small">{{ $field->localizedHelpText() }}</div>
                @endif
            </div>
        @endforeach

        @if ($captchaProvider !== 'none')
            <div class="col-12 mt-3">
                {!! app(\App\Services\CaptchaService::class)->renderWidget($captchaProvider) !!}
            </div>
        @endif

        <div class="{{ $submitWrapperClass }}">
            <button type="submit" class="{{ $submitButtonClass }}">
                {{ $form->translate('submit_button_text') ?: 'Submit' }}
            </button>
        </div>
    </div>
</form>

@if ($form->fields->some(fn ($f) => ! empty($f->conditional_logic['conditions'])))
    {!! app(\App\Services\FormConditionalLogic::class)->renderJavaScript($form) !!}
@endif
