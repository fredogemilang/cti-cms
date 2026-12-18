<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\Plugin;
use App\Models\Setting;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Plugins\PartnerRewardCatalog\Http\Controllers\CatalogController;
use Plugins\PartnerRewardCatalog\Providers\PartnerRewardCatalogServiceProvider;
use Plugins\PartnerRewardCatalog\Support\CatalogStore;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class PartnerRewardCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function activatePlugin(): void
    {
        $loader = require base_path('vendor/autoload.php');
        $loader->addPsr4('Plugins\\PartnerRewardCatalog\\', base_path('plugins/partner-reward-catalog/src'));

        $plugin = Plugin::firstOrCreate(
            ['slug' => 'partner-reward-catalog'],
            [
                'name' => 'Partner Reward Catalog',
                'version' => '1.0.0',
                'provider' => PartnerRewardCatalogServiceProvider::class,
                'is_active' => true,
            ]
        );
        if (! $plugin->is_active) {
            $plugin->update(['is_active' => true]);
        }
        app()->register(PartnerRewardCatalogServiceProvider::class);
    }

    public function test_public_catalog_returns_404_when_no_pdf_uploaded_and_200_when_pdf_present(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $this->activatePlugin();

        $controller = app(CatalogController::class);

        try {
            $controller->show(request());
            $this->fail('Expected NotFoundHttpException when no catalog PDF is uploaded.');
        } catch (NotFoundHttpException $e) {
            $this->assertSame(404, $e->getStatusCode());
        }

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $pdfBytes = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF";
        $pdf = UploadedFile::fake()->createWithContent('catalog-live.pdf', $pdfBytes);

        CatalogStore::saveCatalog([
            'title_en' => 'Partner Reward Catalog',
            'title_id' => 'Katalog Reward Partner',
            'allow_download' => true,
        ], $pdf);

        $html = $controller->show(request())->render();
        $this->assertStringContainsString('id="flipbook-shell"', $html);
        $this->assertStringContainsString('id="partner-reward-catalog-root"', $html);

        // Removing the PDF must revert /partner-reward-catalog back to 404
        CatalogStore::removePdf();

        try {
            $controller->show(request());
            $this->fail('Expected NotFoundHttpException after removing catalog PDF.');
        } catch (NotFoundHttpException $e) {
            $this->assertSame(404, $e->getStatusCode());
        }
    }

    public function test_partner_page_hides_reward_catalog_cta_when_pdf_is_empty_and_shows_when_uploaded(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        Setting::set('active_theme', 'csi');
        Setting::set('available_locales', 'en,id');
        Setting::set('default_locale', 'en');
        $this->activatePlugin();

        $loader = require base_path('vendor/autoload.php');
        $loader->addPsr4('Themes\\Csi\\', base_path('themes/csi/src'));
        view()->addNamespace('csi', base_path('themes/csi/views'));

        $admin = User::factory()->create();

        $page = Page::create([
            'title' => 'Partner Program',
            'slug' => 'partner',
            'template' => 'partner',
            'status' => 'published',
            'author_id' => $admin->id,
            'translations' => [
                'id' => ['title' => 'Program Mitra', 'slug' => 'partner'],
            ],
        ]);

        // 1. No PDF uploaded -> CTA button hidden in both EN and ID
        $this->assertFalse(CatalogStore::promoBanner('en')['has_pdf']);
        $this->assertFalse(CatalogStore::promoBanner('id')['has_pdf']);

        app()->setLocale('en');
        $htmlEnEmpty = view('csi::pages.partner', ['page' => $page])->render();
        $this->assertStringNotContainsString('Explore the Partner Reward Catalog', $htmlEnEmpty);

        app()->setLocale('id');
        $htmlIdEmpty = view('csi::pages.partner', ['page' => $page])->render();
        $this->assertStringNotContainsString('Lihat Katalog Hadiah Mitra', $htmlIdEmpty);

        // 2. Upload PDF -> CTA button shown in both EN and ID
        $this->actingAs($admin);

        $pdfBytes = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF";
        $pdf = UploadedFile::fake()->createWithContent('catalog-2027.pdf', $pdfBytes);
        CatalogStore::saveCatalog([], $pdf);

        $this->assertTrue(CatalogStore::promoBanner('en')['has_pdf']);
        $this->assertTrue(CatalogStore::promoBanner('id')['has_pdf']);

        app()->setLocale('en');
        $htmlEnWithPdf = view('csi::pages.partner', ['page' => $page])->render();
        $this->assertStringContainsString('Explore the Partner Reward Catalog', $htmlEnWithPdf);

        app()->setLocale('id');
        $htmlIdWithPdf = view('csi::pages.partner', ['page' => $page])->render();
        $this->assertStringContainsString('Lihat Katalog Hadiah Mitra', $htmlIdWithPdf);
    }

    public function test_uploading_new_pdf_replaces_previous_pdf_file_and_media_record(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $this->activatePlugin();

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $pdfBytes = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF";

        $firstPdf = UploadedFile::fake()->createWithContent('catalog-v1.pdf', $pdfBytes);
        $firstConfig = CatalogStore::saveCatalog([
            'title_en' => 'Partner Reward Catalog',
            'title_id' => 'Katalog Reward Partner',
            'allow_download' => true,
        ], $firstPdf);

        $firstMediaId = $firstConfig['media_id'];
        $firstPath = $firstConfig['file_path'];

        $this->assertNotNull($firstMediaId);
        $this->assertTrue(Storage::disk('public')->exists($firstPath));
        $this->assertDatabaseHas('media', ['id' => $firstMediaId]);

        $secondPdf = UploadedFile::fake()->createWithContent('catalog-v2.pdf', $pdfBytes);
        $secondConfig = CatalogStore::saveCatalog([
            'title_en' => 'Partner Reward Catalog 2026',
            'title_id' => 'Katalog Reward Partner 2026',
            'allow_download' => true,
        ], $secondPdf);

        $secondMediaId = $secondConfig['media_id'];
        $secondPath = $secondConfig['file_path'];

        $this->assertNotSame($firstMediaId, $secondMediaId);
        $this->assertFalse(Storage::disk('public')->exists($firstPath));
        $this->assertDatabaseMissing('media', ['id' => $firstMediaId]);
        $this->assertTrue(Storage::disk('public')->exists($secondPath));
        $this->assertDatabaseHas('media', ['id' => $secondMediaId, 'original_filename' => 'catalog-v2.pdf']);
    }

    public function test_selecting_and_clearing_cover_banner_from_media_library_preserves_media_records(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $this->activatePlugin();

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $mediaService = app(MediaService::class);
        $firstMedia = $mediaService->upload(UploadedFile::fake()->image('cover-2026.png', 1200, 675), [
            'title' => 'Cover 2026',
            'uploaded_by' => $admin->id,
        ]);
        $secondMedia = $mediaService->upload(UploadedFile::fake()->image('cover-2027.png', 1200, 675), [
            'title' => 'Cover 2027',
            'uploaded_by' => $admin->id,
        ]);

        $cfg1 = CatalogStore::saveCatalog([
            'cover_media_id' => $firstMedia->id,
            'promo_title_en' => 'Annual Partner Incentive Trip 2027',
            'promo_title_id' => 'Annual Partner Incentive Trip 2027',
            'promo_cta_text_en' => 'Explore the Partner Reward Catalog',
            'promo_cta_text_id' => 'Lihat Katalog Hadiah Mitra',
        ]);

        $this->assertSame($firstMedia->id, $cfg1['cover_media_id']);
        $this->assertTrue(Storage::disk('public')->exists($cfg1['cover_image_path']));

        $cfg2 = CatalogStore::saveCatalog([
            'cover_media_id' => $secondMedia->id,
            'promo_title_en' => 'Partner Trip Tokyo 2028',
            'promo_title_id' => 'Perjalanan Mitra Tokyo 2028',
        ]);

        $this->assertSame($secondMedia->id, $cfg2['cover_media_id']);
        // Both Media Library records must stay intact when swapping via Media Library picker
        $this->assertDatabaseHas('media', ['id' => $firstMedia->id]);
        $this->assertDatabaseHas('media', ['id' => $secondMedia->id]);
        $this->assertTrue(Storage::disk('public')->exists($secondMedia->webp_path ?? $secondMedia->path));

        $bannerEn = CatalogStore::promoBanner('en');
        $bannerId = CatalogStore::promoBanner('id');
        $this->assertSame('/partner-reward-catalog', $bannerEn['cta_url']);
        $this->assertSame('Partner Trip Tokyo 2028', $bannerEn['title']);
        $this->assertSame('Perjalanan Mitra Tokyo 2028', $bannerId['title']);
        $this->assertSame($cfg2['cover_image_path'], $bannerEn['cover_path']);

        // Clearing cover selection must keep the Media Library item untouched
        $cleared = CatalogStore::removeCoverImage();
        $this->assertNull($cleared['cover_media_id']);
        $this->assertNull($cleared['cover_image_path']);
        $this->assertDatabaseHas('media', ['id' => $secondMedia->id]);
    }
}
