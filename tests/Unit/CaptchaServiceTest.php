<?php

namespace Tests\Unit;

use App\Services\CaptchaService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CaptchaServiceTest extends TestCase
{
    #[Test]
    public function recaptcha_v2_returns_empty_when_site_key_is_not_configured(): void
    {
        config(['services.recaptcha.site_key' => '']);

        $service = new CaptchaService;

        $this->assertSame('', $service->renderWidget('recaptcha_v2'));
    }

    #[Test]
    public function recaptcha_v2_lazy_loads_script_without_eager_script_tag(): void
    {
        config(['services.recaptcha.site_key' => 'test-site-key-123']);

        $html = (new CaptchaService)->renderWidget('recaptcha_v2');

        $this->assertStringContainsString('class="g-recaptcha"', $html);
        $this->assertStringContainsString('data-sitekey="test-site-key-123"', $html);
        $this->assertStringContainsString('min-height:78px', $html);
        $this->assertStringContainsString('IntersectionObserver', $html);
        $this->assertStringNotContainsString('<script src="https://www.google.com/recaptcha/api.js"', $html);
    }

    #[Test]
    public function recaptcha_and_turnstile_fail_closed_when_secret_key_is_missing(): void
    {
        config([
            'services.recaptcha.secret_key' => '',
            'services.turnstile.secret_key' => '',
        ]);

        $service = new CaptchaService;

        $this->assertFalse($service->verify('recaptcha_v2', 'qa-token-0001'));
        $this->assertFalse($service->verify('recaptcha_v3', 'qa-token-0001'));
        $this->assertFalse($service->verify('turnstile', 'qa-token-0001'));
    }

    #[Test]
    public function public_test_captcha_keys_are_rejected_in_production_environment(): void
    {
        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            config([
                'services.recaptcha.site_key' => '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI',
                'services.recaptcha.secret_key' => '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe',
                'services.turnstile.site_key' => '1x00000000000000000000AA',
                'services.turnstile.secret_key' => '1x0000000000000000000000000000000AA',
            ]);

            $service = new CaptchaService;

            $this->assertFalse($service->verify('recaptcha_v2', 'qa-token-0001'));
            $this->assertFalse($service->verify('turnstile', 'qa-token-0001'));
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }
}
