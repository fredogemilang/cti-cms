<?php

namespace Plugins\WhatsappVerifier\Providers;

use App\Models\FormField;
use App\Providers\CmsPluginServiceProvider;
use App\Services\SettingsRegistry;
use App\Support\Filter;
use Plugins\WhatsappVerifier\Services\WhatsappGatewayService;

class WhatsappVerifierServiceProvider extends CmsPluginServiceProvider
{
    protected string $pluginSlug = 'whatsapp-verifier';

    /**
     * Register bindings in the container.
     */
    protected function registerBindings(): void
    {
        $this->app->singleton(WhatsappGatewayService::class, function () {
            return new WhatsappGatewayService;
        });
    }

    /**
     * Bootstrap plugin services.
     */
    public function boot(): void
    {
        parent::boot();

        // Allow anonymous visitors on LiteSpeed full-page cached pages to request/verify OTPs
        // without hitting stale CSRF tokens (protected by IP/phone rate limiters and HMAC signed tokens).
        if (class_exists(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class)) {
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::except([
                'api/plugins/whatsapp-verifier/*',
            ]);
        } elseif (class_exists(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)) {
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::except([
                'api/plugins/whatsapp-verifier/*',
            ]);
        }

        // 1. Register field type into Form Studio
        $custom = $this->app->bound('theme_custom_field_types') ? $this->app->make('theme_custom_field_types') : [];
        $hasWaType = collect($custom)->contains('type', 'wa_verified_phone');
        if (! $hasWaType) {
            $custom[] = [
                'type' => 'wa_verified_phone',
                'label' => 'WA Verified Phone',
                'icon' => 'verified_user',
                'category' => 'advanced',
            ];
            $this->app->instance('theme_custom_field_types', $custom);
        }

        // 2. Hook into server-side form submission validation
        Filter::add('form.validate_field', function ($validation, FormField $field, $value, array $data, $request) {
            if ($validation !== true) {
                return $validation; // Built-in validation failed already
            }

            // Target phone fields: 'tel', 'wa_verified_phone', or field_id 'phone'
            $isPhoneField = in_array($field->type, ['tel', 'wa_verified_phone'], true)
                || $field->field_id === 'phone'
                || str_contains(strtolower($field->field_id), 'phone')
                || str_contains(strtolower($field->field_id), 'whatsapp');

            if (! $isPhoneField) {
                return true;
            }

            // Follow core form field requirement setting (user preference: "ikut settingan form sekarang")
            $isEmpty = empty($value);
            if ($field->is_required && $isEmpty) {
                return "{$field->label} is required.";
            }

            // If empty and not required, pass validation
            if ($isEmpty) {
                return true;
            }

            // If value is provided (or if required), verify that it was verified via WhatsApp OTP
            $service = app(WhatsappGatewayService::class);
            $token = $data['_wa_verification_token'] ?? null;

            if (! $service->isPhoneVerified((string) $value, $token, $request)) {
                return t('kouventa.Please verify your WhatsApp phone number with the OTP code.', 'Please verify your WhatsApp phone number with the OTP code.');
            }

            return true;
        }, 15);
    }

    /**
     * Register settings in Admin Panel (/admin/settings/whatsapp-verifier).
     */
    protected function registerSettings(SettingsRegistry $registry): void
    {
        $registry->registerGroup('whatsapp-verifier', [
            'label' => 'WhatsApp Verifier',
            'icon' => 'chat',
            'order' => 115,
            'description' => 'Configure Kouventa Open API v1 WhatsApp OTP Gateway integration for form phone verification.',
            'fields' => [
                [
                    'key' => 'wa_verifier_auth_url',
                    'label' => 'Auth Generate Key URL',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_AUTH_URL,
                    'rules' => ['required', 'url'],
                    'help' => 'Endpoint to generate authentication token (POST /open-api/v1/auth/gen/key).',
                    'order' => 10,
                ],
                [
                    'key' => 'wa_verifier_refresh_url',
                    'label' => 'Auth Refresh Token URL',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_REFRESH_URL,
                    'rules' => ['required', 'url'],
                    'help' => 'Endpoint to refresh expired authentication token (POST /open-api/v1/auth/gen/key/refresh).',
                    'order' => 15,
                ],
                [
                    'key' => 'wa_verifier_auth_user',
                    'label' => 'Auth Username',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_AUTH_USER,
                    'rules' => ['required', 'string'],
                    'help' => 'Username for Kouventa Open API authentication.',
                    'order' => 20,
                ],
                [
                    'key' => 'wa_verifier_auth_password',
                    'label' => 'Auth Password',
                    'type' => 'password',
                    'default' => WhatsappGatewayService::DEFAULT_AUTH_PASSWORD,
                    'rules' => ['required', 'string'],
                    'help' => 'Password for Kouventa Open API authentication.',
                    'order' => 25,
                ],
                [
                    'key' => 'wa_verifier_send_url',
                    'label' => 'WhatsApp Send Chat URL',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_SEND_URL,
                    'rules' => ['required', 'url'],
                    'help' => 'Endpoint for WhatsApp chat sending (POST /open-api/v1/wa/send).',
                    'order' => 30,
                ],
                [
                    'key' => 'wa_verifier_source',
                    'label' => 'Source Sender Number',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_SOURCE,
                    'rules' => ['required', 'string'],
                    'help' => 'Registered WhatsApp sender phone number (e.g. 6285280949089).',
                    'order' => 35,
                ],
                [
                    'key' => 'wa_verifier_template_uid',
                    'label' => 'Template UID',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_TEMPLATE_UID,
                    'rules' => ['required', 'string'],
                    'help' => 'Registered WhatsApp Template UID.',
                    'order' => 40,
                ],
                [
                    'key' => 'wa_verifier_otp_message',
                    'label' => 'Additional Text (Body Param 2)',
                    'type' => 'text',
                    'default' => WhatsappGatewayService::DEFAULT_OTP_MESSAGE,
                    'rules' => ['required', 'string'],
                    'help' => 'Additional text sent in body_parameter index 1.',
                    'order' => 45,
                ],
                [
                    'key' => 'wa_verifier_otp_expiry',
                    'label' => 'OTP Expiry (Minutes)',
                    'type' => 'number',
                    'default' => 5,
                    'rules' => ['required', 'integer', 'min:1'],
                    'help' => 'How long the OTP is valid before expiring.',
                    'order' => 50,
                ],
                [
                    'key' => 'wa_verifier_cooldown',
                    'label' => 'Resend Cooldown (Seconds)',
                    'type' => 'number',
                    'default' => 60,
                    'rules' => ['required', 'integer', 'min:10'],
                    'help' => 'Countdown timer before user can request another OTP.',
                    'order' => 60,
                ],
                [
                    'key' => 'wa_verifier_simulation_mode',
                    'label' => 'Simulation Mode (Dev / Testing)',
                    'type' => 'boolean',
                    'default' => false,
                    'rules' => ['nullable', 'boolean'],
                    'help' => 'If enabled, OTP code will be logged to server logs without calling the real WhatsApp Gateway (useful for testing).',
                    'order' => 70,
                ],
            ],
        ]);
    }
}
