<?php

namespace App\Providers;

use App\Mail\Transport\BrevoApiTransport;
use App\Models\Setting;
use Illuminate\Contracts\Mail\Factory as MailFactory;
use Illuminate\Support\ServiceProvider;

class BrevoMailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Defer touching settings until boot to avoid hitting the DB during package discovery.
    }

    public function boot(): void
    {
        // Register the 'brevo' mail driver with Laravel's MailManager.
        // Always available — only used when the Brevo mailer is referenced.
        $this->app->afterResolving(MailFactory::class, function (MailFactory $mailer) {
            $mailer->extend('brevo', function (array $config = []) {
                $apiKey = (string) (Setting::get('brevo_api_key', '') ?: env('BREVO_API_KEY', ''));
                $senderEmail = Setting::get('brevo_sender_email') ?: env('BREVO_SENDER_EMAIL') ?: config('mail.from.address');
                $senderName = Setting::get('brevo_sender_name') ?: env('BREVO_SENDER_NAME') ?: config('mail.from.name');

                return new BrevoApiTransport(
                    apiKey: $apiKey,
                    defaultSenderEmail: $senderEmail ?: null,
                    defaultSenderName: $senderName ?: null,
                );
            });
        });

        // When the toggle is on or configured in .env, point Laravel at the brevo mailer + inject from-address.
        try {
            $isBrevoEnabled = Setting::get('brevo_enabled', false)
                || env('MAIL_MAILER') === 'brevo'
                || ! empty(env('BREVO_API_KEY'));

            if ($isBrevoEnabled) {
                $this->configureMailUsingBrevo();
            }
        } catch (\Throwable $e) {
            // Settings table not yet migrated — silently skip Brevo configuration.
        }
    }

    protected function configureMailUsingBrevo(): void
    {
        // Make sure config has a 'brevo' mailer entry the factory can resolve
        config([
            'mail.mailers.brevo' => ['transport' => 'brevo'],
            'mail.default' => 'brevo',
        ]);

        // Override From if sender configured
        $senderEmail = Setting::get('brevo_sender_email') ?: env('BREVO_SENDER_EMAIL');
        $senderName = Setting::get('brevo_sender_name') ?: env('BREVO_SENDER_NAME');
        if ($senderEmail) {
            config([
                'mail.from.address' => $senderEmail,
                'mail.from.name' => $senderName ?: config('mail.from.name'),
            ]);
        }
    }
}
