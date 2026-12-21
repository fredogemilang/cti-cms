<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CookieConsentBannerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function banner_does_not_render_when_enable_cookie_consent_is_off(): void
    {
        Setting::set('enable_cookie_consent', false, 'general', 'boolean');
        Setting::flushMemo();

        $html = Blade::render('<x-cookie-banner />');

        $this->assertStringNotContainsString('id="cms-cookie-banner"', $html);
    }

    #[Test]
    public function banner_renders_in_english_and_indonesian_when_enabled(): void
    {
        Setting::set('default_locale', 'en', 'languages', 'string');
        Setting::set('available_locales', 'en,id', 'languages', 'string');
        Setting::set('enable_cookie_consent', true, 'general', 'boolean');
        Setting::flushMemo();

        $author = User::factory()->create();
        $privacy = Page::create([
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'status' => 'published',
            'author_id' => $author->id,
            'template' => 'default',
        ]);
        $privacy->setTranslation('slug', 'id', 'kebijakan-privasi');
        $privacy->save();

        app()->setLocale('en');
        $htmlEn = Blade::render('<x-cookie-banner accent="#04B1C7" />');
        $this->assertStringContainsString('id="cms-cookie-banner"', $htmlEn);
        $this->assertStringContainsString('--cms-cookie-accent: #04B1C7;', $htmlEn);
        $this->assertStringContainsString('We value your privacy', $htmlEn);
        $this->assertStringContainsString('Accept All', $htmlEn);
        $this->assertStringContainsString('/privacy-policy', $htmlEn);

        app()->setLocale('id');
        $htmlId = Blade::render('<x-cookie-banner accent="#04B1C7" />');
        $this->assertStringContainsString('Kami menghargai privasi Anda', $htmlId);
        $this->assertStringContainsString('Terima Semua', $htmlId);
        $this->assertStringContainsString('/kebijakan-privasi', $htmlId);
    }
}
