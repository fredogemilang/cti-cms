<?php

namespace Tests\Feature;

use App\Models\Form;
use App\Models\Plugin;
use App\Models\Setting;
use App\Models\Theme;
use App\Models\User;
use App\Services\ThemeLoader;
use Database\Seeders\FormsSeeder;
use Database\Seeders\StringTranslationsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Plugins\CsiMenus\Models\NavMenu;
use Plugins\CsiMenus\Models\NavMenuItem;
use Plugins\Posts\Models\Category;
use Plugins\Posts\Models\Post;
use Plugins\Posts\Models\PostAuthor;
use Plugins\Posts\Models\Setting as PostsSetting;
use Plugins\Posts\Models\Tag;
use Plugins\Posts\Providers\PostsServiceProvider;
use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->actingAs($user);

        $loader = require base_path('vendor/autoload.php');
        $loader->addPsr4('Plugins\\CsiMenus\\', base_path('plugins/csi-menus/src'));
        $loader->addPsr4('Plugins\\Posts\\', base_path('plugins/posts/src'));

        if (! Schema::hasTable('csi_nav_menus')) {
            $menuMig = require base_path('plugins/csi-menus/database/migrations/2026_11_18_000001_create_csi_nav_menus_tables.php');
            $menuMig->up();
        }

        foreach (glob(base_path('plugins/posts/database/migrations/*.php')) ?: [] as $migFile) {
            $mig = require $migFile;
            $mig->up();
        }

        Plugin::firstOrCreate(
            ['slug' => 'csi-menus'],
            [
                'name' => 'CSI Menus',
                'version' => '1.0.0',
                'provider' => \Plugins\CsiMenus\Providers\CsiMenusServiceProvider::class,
                'is_active' => true,
            ]
        );
        app()->register(\Plugins\CsiMenus\Providers\CsiMenusServiceProvider::class);

        Plugin::firstOrCreate(
            ['slug' => 'posts'],
            [
                'name' => 'Posts & Blog',
                'version' => '1.0.0',
                'provider' => PostsServiceProvider::class,
                'is_active' => true,
            ]
        );

        Setting::set('default_locale', 'en');
        Setting::set('available_locales', 'en,id');
        Setting::set('permalink_post_base', 'news-blog');
        Setting::set('permalink_category_base', 'category');
        Setting::set('permalink_tag_base', 'tag');
        PostsSetting::set('archive_slug', 'news-blog');
        PostsSetting::set('archive_slug_id', 'news-blog');
        PostsSetting::set('posts_per_page', '9');

        app()->register(PostsServiceProvider::class);
        Route::getRoutes()->refreshNameLookups();

        $theme = Theme::firstOrCreate(
            ['slug' => 'csi'],
            ['name' => 'CSI Theme', 'version' => '1.0.0', 'is_active' => true]
        );
        app(ThemeLoader::class)->setActiveTheme($theme);
    }

    public function test_csi_news_blog_archive_and_single_article_render_in_en_and_id(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);

        $this->seed(StringTranslationsSeeder::class);
        $this->seed(FormsSeeder::class);

        $form = Form::where('slug', 'contact-inquiry')->first();
        if ($form && function_exists('set_setting')) {
            set_setting('form_placeholder_contact_form', $form->id);
        }

        $header = NavMenu::create(['name' => 'Header', 'slug' => 'header', 'location' => 'header']);
        NavMenuItem::create([
            'menu_id' => $header->id,
            'title' => 'News & Blog',
            'url' => '/news-blog',
            'item_type' => 'link',
            'order' => 1,
            'is_active' => true,
        ]);

        $categories = [];
        foreach ([
            ['News', 'news', 'Berita'],
            ['Infrastructure', 'infrastructure', 'Infrastruktur'],
            ['Cloud', 'cloud', 'Cloud'],
            ['Data & Platform', 'data-platform', 'Data & Platform'],
            ['Security', 'security', 'Keamanan'],
            ['Services', 'services', 'Layanan'],
            ['AI', 'ai', 'AI'],
        ] as $idx => [$name, $slug, $nameId]) {
            $categories[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
                'order' => $idx + 1,
                'translations' => ['id' => ['name' => $nameId, 'slug' => $slug]],
            ]);
        }

        $tag = Tag::create([
            'name' => 'Database',
            'slug' => 'database',
            'translations' => ['id' => ['name' => 'Database', 'slug' => 'database']],
        ]);

        $author = PostAuthor::firstOrCreate(
            ['id' => auth()->id()],
            [
                'name' => 'Danurdhara Suluh Prasasta',
                'slug' => 'danurdhara-suluh-prasasta',
                'email' => 'editorial@converion.com',
                'bio' => 'CTI Group Content Writer',
            ]
        );
        $author->update([
            'name' => 'Danurdhara Suluh Prasasta',
            'bio' => 'CTI Group Content Writer',
        ]);

        $olderPost = Post::create([
            'title' => 'Earlier Infrastructure Guide',
            'slug' => 'earlier-infrastructure-guide',
            'excerpt' => 'How modern rack architecture improves density.',
            'content' => '<h2>Compute Scaling</h2><p>Enterprise servers require resilient networking.</p>',
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'is_featured' => false,
            'translations' => [
                'id' => [
                    'title' => 'Panduan Infrastruktur Sebelumnya',
                    'slug' => 'earlier-infrastructure-guide',
                    'excerpt' => 'Bagaimana arsitektur rak modern meningkatkan efisiensi.',
                    'content' => '<h2>Skalabilitas Komputasi</h2><p>Server enterprise membutuhkan jaringan andal.</p>',
                ],
            ],
        ]);
        $olderPost->categories()->attach([$categories['infrastructure']->id]);

        $featuredPost = Post::create([
            'title' => 'From Transaction to Analysis: How OLTP Databases Scale with Business Growth',
            'slug' => 'dari-transaksi-ke-analisis-oltp-database',
            'excerpt' => 'Modern transactional systems need real-time HTAP scalability.',
            'content' => '<h2>Why Do Databases Become More Complex</h2><p>Growing businesses outgrow <span style="font-style: italic">single</span> instances.</p><h3>Routing Every Transaction Path</h3><p>Sharding adds operational overhead.</p>',
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_featured' => true,
            'translations' => [
                'id' => [
                    'title' => 'Dari Transaksi ke Analisis: Bagaimana OLTP Database Mengikuti Skala Bisnis',
                    'slug' => 'dari-transaksi-ke-analisis-oltp-database',
                    'excerpt' => 'Sistem transaksional modern membutuhkan skalabilitas HTAP secara real-time.',
                    'content' => '<h2>Mengapa Database Semakin Kompleks</h2><p>Pertumbuhan bisnis melampaui kapasitas instance tunggal.</p>',
                ],
            ],
        ]);
        $featuredPost->categories()->attach([$categories['data-platform']->id]);
        $featuredPost->tags()->attach([$tag->id]);

        $newerPost = Post::create([
            'title' => 'Next-Gen Zero Trust Network Architecture',
            'slug' => 'next-gen-zero-trust-network-architecture',
            'excerpt' => 'Eliminate implicit network trust across hybrid cloud environments.',
            'content' => '<h2>Zero Trust Principles</h2><p>Verify explicitly before granting access.</p>',
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now(),
            'is_featured' => false,
            'translations' => [
                'id' => [
                    'title' => 'Arsitektur Jaringan Zero Trust Generasi Baru',
                    'slug' => 'next-gen-zero-trust-network-architecture',
                    'excerpt' => 'Hilangkan kepercayaan implisit di lingkungan hybrid cloud.',
                    'content' => '<h2>Prinsip Zero Trust</h2><p>Verifikasi eksplisit sebelum memberikan akses.</p>',
                ],
            ],
        ]);
        $newerPost->categories()->attach([$categories['security']->id]);

        auth()->logout();

        $this->assertSame(url('/news-blog'), route('posts.index'));
        $this->assertSame(url('/news-blog/category/security'), route('posts.category', ['category' => 'security']));
        $this->assertSame(
            url('/news-blog/dari-transaksi-ke-analisis-oltp-database'),
            route('posts.show', ['slug' => 'dari-transaksi-ke-analisis-oltp-database'])
        );

        // 1. Master News & Blog archive page (EN) through real plugin route
        app()->setLocale('en');
        $archiveReq = Request::create('/news-blog', 'GET');
        $archiveRoute = Route::getRoutes()->getByName('posts.index')->bind($archiveReq);
        $archiveReq->setRouteResolver(fn () => $archiveRoute);
        $this->app->instance('request', $archiveReq);
        $archiveOut = $archiveRoute->run();
        $archiveHtml = $archiveOut instanceof \Illuminate\Contracts\View\View ? $archiveOut->render() : (string) $archiveOut;
        $this->assertStringContainsString('Insights &amp; Industry Updates', $archiveHtml);
        $this->assertStringContainsString('Infrastructure', $archiveHtml);
        $this->assertStringContainsString('Data &amp; Platform', $archiveHtml);
        $this->assertStringContainsString('From Transaction to Analysis: How OLTP Databases Scale with Business Growth', $archiveHtml);
        $this->assertStringContainsString('Next-Gen Zero Trust Network Architecture', $archiveHtml);

        // 2. Category filter archive (Security)
        $catReq = Request::create('/news-blog/category/security', 'GET');
        $catRoute = Route::getRoutes()->getByName('posts.category')->bind($catReq);
        $catReq->setRouteResolver(fn () => $catRoute);
        $this->app->instance('request', $catReq);
        $catOut = $catRoute->run();
        $catHtml = $catOut instanceof \Illuminate\Contracts\View\View ? $catOut->render() : (string) $catOut;
        $this->assertStringContainsString('Next-Gen Zero Trust Network Architecture', $catHtml);
        $this->assertStringNotContainsString('Earlier Infrastructure Guide', $catHtml);

        // 3. Single Article page (EN) with TOC, Related, Category, Tags, Prev/Next
        $singleReq = Request::create('/news-blog/dari-transaksi-ke-analisis-oltp-database/', 'GET');
        $singleRoute = Route::getRoutes()->getByName('posts.show')->bind($singleReq);
        $singleReq->setRouteResolver(fn () => $singleRoute);
        $this->app->instance('request', $singleReq);
        $singleOut = $singleRoute->run();
        $singleHtml = $singleOut instanceof \Illuminate\Contracts\View\View ? $singleOut->render() : (string) $singleOut;
        $this->assertStringContainsString('From Transaction to Analysis: How OLTP Databases Scale with Business Growth', $singleHtml);
        $this->assertStringContainsString('Danurdhara Suluh Prasasta', $singleHtml);
        $this->assertStringContainsString('Contents', $singleHtml);
        $this->assertStringContainsString('Why Do Databases Become More Complex', $singleHtml);
        $this->assertStringContainsString('id="why-do-databases-become-more-complex"', $singleHtml);
        $this->assertStringContainsString('Recent Related Articles', $singleHtml);
        $this->assertStringContainsString('Category', $singleHtml);
        $this->assertStringContainsString('Popular Tags', $singleHtml);
        $this->assertStringContainsString('Database', $singleHtml);
        $this->assertStringContainsString('Previous Article', $singleHtml);
        $this->assertStringContainsString('Next Article', $singleHtml);

        // 4. Single Article page (ID)
        app()->setLocale('id');
        $idReq = Request::create('/id/news-blog/dari-transaksi-ke-analisis-oltp-database/', 'GET');
        $this->app->instance('request', $idReq);
        $idHtml = view('csi::posts.single', [
            'post' => $featuredPost,
            'dateFormat' => 'M d, Y',
        ])->render();
        $this->assertStringContainsString('Dari Transaksi ke Analisis: Bagaimana OLTP Database Mengikuti Skala Bisnis', $idHtml);
        $this->assertStringContainsString('Daftar Isi', $idHtml);
        $this->assertStringContainsString('Artikel Terkait Terbaru', $idHtml);
        $this->assertStringContainsString('Artikel Sebelumnya', $idHtml);
        $this->assertStringContainsString('Artikel Selanjutnya', $idHtml);
    }

    public function test_id_only_posts_hide_en_switcher_redirect_en_archive_and_link_to_id_from_en_pages(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);

        $this->seed(StringTranslationsSeeder::class);
        $this->seed(FormsSeeder::class);

        Setting::set('locale_switcher_enabled', '1');
        $form = Form::where('slug', 'contact-inquiry')->first();
        if ($form && function_exists('set_setting')) {
            set_setting('form_placeholder_contact_form', $form->id);
        }

        $header = NavMenu::create(['name' => 'Header', 'slug' => 'header', 'location' => 'header']);
        NavMenuItem::create([
            'menu_id' => $header->id,
            'title' => 'News & Blog',
            'url' => '/news-blog',
            'translations' => ['id' => ['title' => 'Berita & Blog', 'url' => '/news-blog']],
            'item_type' => 'link',
            'order' => 1,
            'is_active' => true,
        ]);

        $author = PostAuthor::firstOrCreate(
            ['id' => auth()->id()],
            ['name' => 'Editorial', 'slug' => 'editorial', 'email' => 'editorial@converion.com']
        );

        $idOnlyPost = Post::create([
            'title' => '',
            'slug' => 'artikel-khusus-indonesia',
            'excerpt' => null,
            'content' => null,
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now(),
            'translations' => [
                'id' => [
                    'title' => 'Artikel Khusus Indonesia',
                    'slug' => 'artikel-khusus-indonesia',
                    'excerpt' => 'Ringkasan artikel Indonesia.',
                    'content' => '<h2>Bagian Satu</h2><p>Isi artikel Indonesia.</p>',
                ],
            ],
        ]);

        auth()->logout();

        $this->assertFalse($idOnlyPost->hasTranslationForLocale('en'));
        $this->assertTrue($idOnlyPost->hasTranslationForLocale('id'));
        $this->assertSame(['id'], $idOnlyPost->availableTranslationLocales());
        $this->assertSame('Artikel Khusus Indonesia', $idOnlyPost->displayTitle());
        $this->assertStringContainsString('/id/news-blog/artikel-khusus-indonesia', $idOnlyPost->getUrl('en'));
        $this->assertStringContainsString('/id/news-blog/artikel-khusus-indonesia', $idOnlyPost->getUrl('id'));

        // EN archive redirects to /id/news-blog when zero EN posts exist
        app()->setLocale('en');
        $archiveReq = Request::create('/news-blog', 'GET');
        $archiveRoute = Route::getRoutes()->getByName('posts.index')->bind($archiveReq);
        $archiveReq->setRouteResolver(fn () => $archiveRoute);
        $this->app->instance('request', $archiveReq);
        $archiveOut = $archiveRoute->run();
        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $archiveOut);
        $this->assertStringContainsString('/id/news-blog', $archiveOut->getTargetUrl());

        // Header on EN root renders News & Blog menu pointing to /id/news-blog and switcher with EN + ID
        app()->setLocale('en');
        $homeReq = Request::create('/', 'GET');
        $this->app->instance('request', $homeReq);
        view()->share('post', null);
        request()->attributes->remove('post');
        $homeHeaderHtml = view('csi::partials.header')->render();
        $this->assertStringContainsString(url('/id/news-blog'), $homeHeaderHtml);
        $this->assertMatchesRegularExpression('/aria-label="Language".*?\bEN\b.*?\bID\b/s', $homeHeaderHtml);

        // Header on ID-only single post renders ONLY ID in switcher (EN hidden)
        app()->setLocale('id');
        $singleReq = Request::create('/id/news-blog/artikel-khusus-indonesia/', 'GET');
        $this->app->instance('request', $singleReq);
        request()->attributes->set('post', $idOnlyPost);
        view()->share('post', $idOnlyPost);
        $postHeaderHtml = view('csi::partials.header')->render();
        $this->assertStringContainsString('>ID<', str_replace(["\n", ' '], '', $postHeaderHtml));
        $this->assertStringNotContainsString('>EN<', str_replace(["\n", ' '], '', $postHeaderHtml));
    }
}
