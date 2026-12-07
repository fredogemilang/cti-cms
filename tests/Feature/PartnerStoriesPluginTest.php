<?php

namespace Tests\Feature;

use App\Models\Plugin;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Plugins\PartnerStories\Livewire\PartnerStoriesManager;
use Plugins\PartnerStories\Providers\PartnerStoriesServiceProvider;
use Plugins\PartnerStories\Support\PartnerStoriesStore;
use Tests\TestCase;
use Themes\Csi\Support\CsiDataProvider;

class PartnerStoriesPluginTest extends TestCase
{
    use RefreshDatabase;

    protected function activatePlugin(): Plugin
    {
        \App\Models\Setting::flushMemo();
        \Illuminate\Support\Facades\Cache::flush();
        $loader = require base_path('vendor/autoload.php');
        $loader->addPsr4('Plugins\\PartnerStories\\', base_path('plugins/partner-stories/src'));
        $loader->addPsr4('Themes\\Csi\\', base_path('themes/csi/src'));

        $plugin = Plugin::firstOrCreate(
            ['slug' => 'partner-stories'],
            [
                'name' => 'Partner Success Stories',
                'version' => '1.0.0',
                'provider' => PartnerStoriesServiceProvider::class,
                'is_active' => true,
            ]
        );

        if (! $plugin->is_active) {
            $plugin->update(['is_active' => true]);
        }

        app()->register(PartnerStoriesServiceProvider::class);

        return $plugin;
    }

    protected function makeFakeJpegBytes(): string
    {
        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(320, 180);
            $bg = imagecolorallocate($img, 4, 177, 199);
            imagefill($img, 0, 0, $bg);
            ob_start();
            imagejpeg($img, null, 85);
            $bytes = (string) ob_get_clean();
            imagedestroy($img);

            return str_pad($bytes, 2000, "\0");
        }

        return str_repeat("\xFF\xD8\xFF\xE0", 512);
    }

    public function test_extracts_youtube_id_from_multiple_url_formats(): void
    {
        $this->activatePlugin();

        $this->assertSame('Qchbhwq1Tyg', PartnerStoriesStore::extractYoutubeId('https://youtu.be/Qchbhwq1Tyg?si=1VzDIa8fC2AANgKp'));
        $this->assertSame('3UYj9gcR74o', PartnerStoriesStore::extractYoutubeId('https://www.youtube.com/watch?v=3UYj9gcR74o&t=15s'));
        $this->assertSame('44QKCyXchB0', PartnerStoriesStore::extractYoutubeId('https://www.youtube.com/shorts/44QKCyXchB0'));
        $this->assertSame('fQPo3UFVVMc', PartnerStoriesStore::extractYoutubeId('https://www.youtube.com/embed/fQPo3UFVVMc'));
        $this->assertNull(PartnerStoriesStore::extractYoutubeId('https://example.com/video'));
    }

    public function test_fetches_youtube_thumbnail_via_media_service_and_publishes_bilingual_stories(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $this->activatePlugin();

        $user = User::factory()->create();
        $this->actingAs($user);

        $jpeg = $this->makeFakeJpegBytes();
        Http::fake([
            'https://i.ytimg.com/vi/*/maxresdefault.jpg' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']),
            'https://www.youtube.com/oembed*' => Http::response(['title' => 'Partner Story Sample Video'], 200),
        ]);

        $stories = PartnerStoriesStore::seedDefaultStories(true);
        $this->assertCount(4, $stories);

        foreach ($stories as $item) {
            $this->assertNotEmpty($item['youtube_id']);
            $this->assertNotEmpty($item['image_media_id']);
            $this->assertNotEmpty($item['image_path']);
            $this->assertStringNotContainsString('ytimg.com', (string) $item['image_path']);
            $this->assertDatabaseHas('media', ['id' => $item['image_media_id']]);
        }

        app()->setLocale('en');
        $enStories = PartnerStoriesStore::publishedStories('en');
        $this->assertCount(4, $enStories);
        $this->assertSame('Read More', $enStories->first()['link_text']);
        $this->assertStringContainsString('youtu.be/', $enStories->first()['link_url']);

        app()->setLocale('id');
        $idStories = PartnerStoriesStore::publishedStories('id');
        $this->assertSame('Selengkapnya', $idStories->first()['link_text']);
        $this->assertStringContainsString('Desty merupakan platform', $idStories->first()['summary']);
    }

    public function test_admin_manager_can_create_reorder_toggle_and_delete_youtube_stories(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $this->activatePlugin();

        $admin = User::factory()->create();
        $role = Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin', 'is_super_admin' => true]);
        $admin->roles()->attach($role->id);
        $admin->refresh();
        $this->actingAs($admin);

        $jpeg = $this->makeFakeJpegBytes();
        Http::fake([
            'https://i.ytimg.com/vi/*' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']),
            'https://www.youtube.com/oembed*' => Http::response(['title' => 'Mock YouTube Title'], 200),
        ]);

        Livewire::test(PartnerStoriesManager::class)
            ->call('startCreate')
            ->set('youtubeUrl', 'https://youtu.be/Qchbhwq1Tyg?si=1VzDIa8fC2AANgKp')
            ->call('pullYoutubeThumbnail')
            ->assertSet('youtubeId', 'Qchbhwq1Tyg')
            ->set('partnerNameEn', 'Mr. Wahyudi Chandra')
            ->set('summaryEn', 'Partnership highlights with Converion Solution Informatica.')
            ->call('saveStory')
            ->assertSet('showEditor', false);

        $all = PartnerStoriesStore::allStories();
        $this->assertCount(1, $all);
        $this->assertSame('Qchbhwq1Tyg', $all[0]['youtube_id']);
        $this->assertNotEmpty($all[0]['image_path']);

        $firstId = $all[0]['id'];
        Livewire::test(PartnerStoriesManager::class)
            ->call('toggleActive', $firstId);

        $this->assertCount(0, PartnerStoriesStore::publishedStories('en'));

        Livewire::test(PartnerStoriesManager::class)
            ->call('deleteStory', $firstId);

        $this->assertCount(0, PartnerStoriesStore::allStories());
    }

    public function test_csi_data_provider_uses_plugin_when_active_and_falls_back_gracefully_when_inactive(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $plugin = $this->activatePlugin();

        PartnerStoriesStore::saveStories([
            [
                'id' => 'test-yt',
                'youtube_url' => 'https://youtu.be/Qchbhwq1Tyg',
                'youtube_id' => 'Qchbhwq1Tyg',
                'image_path' => 'media/sample-thumb.webp',
                'partner_name_en' => 'Mr. Wahyudi Chandra',
                'partner_name_id' => 'Bapak Wahyudi Chandra',
                'summary_en' => 'Story summary EN',
                'summary_id' => 'Ringkasan cerita ID',
                'link_text_en' => 'Read More',
                'link_text_id' => 'Selengkapnya',
                'accent_color' => '#04B1C7',
                'is_active' => true,
            ],
        ]);

        app()->setLocale('en');
        $activeResult = CsiDataProvider::partnerStories();
        $this->assertCount(1, $activeResult);
        $this->assertSame('https://youtu.be/Qchbhwq1Tyg', $activeResult->first()['link_url']);

        $plugin->update(['is_active' => false]);
        \Illuminate\Support\Facades\Cache::flush();

        $inactiveResult = CsiDataProvider::partnerStories();
        $this->assertCount(0, $inactiveResult);
    }
}
