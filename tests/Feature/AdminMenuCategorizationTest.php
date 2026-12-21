<?php

use App\Events\RenderAdminMenu;
use App\Models\CustomPostType;
use App\Models\MenuItem;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\AdminMenuBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    MenuItem::forceCreate(['id' => 1, 'title' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'order' => 1, 'is_active' => true]);
    MenuItem::forceCreate(['id' => 2, 'title' => 'Pages', 'route' => 'admin.pages.index', 'icon' => 'article', 'order' => 2, 'is_active' => true]);
    MenuItem::forceCreate(['id' => 5, 'title' => 'User Management', 'route' => 'admin.users.index', 'icon' => 'group', 'order' => 5, 'is_active' => true]);
    MenuItem::forceCreate(['id' => 9, 'title' => 'Menu Customizer', 'route' => 'admin.menus.index', 'icon' => 'reorder', 'order' => 9, 'is_active' => true]);
    MenuItem::forceCreate(['id' => 10, 'title' => 'Appearance', 'route' => 'admin.themes.index', 'icon' => 'palette', 'order' => 10, 'is_active' => true]);
});

test('sidebar menu uses 4 contiguous canonical sections without duplicate headers or PLUGINS group', function () {
    CustomPostType::create([
        'name' => 'Solutions',
        'singular_label' => 'Solution',
        'plural_label' => 'Solutions',
        'slug' => 'solutions',
        'icon' => 'grid_view',
        'show_in_menu' => true,
        'is_active' => true,
    ]);

    Event::listen(RenderAdminMenu::class, function (RenderAdminMenu $event) {
        $event->addMenuItem([
            'title' => 'Posts',
            'route' => 'admin.posts',
            'url' => '/ctrlpanel/posts',
            'icon' => 'rss_feed',
            'is_active' => true,
            'source' => 'plugin:posts',
            'section' => 'CONTENT',
            'order' => 20,
        ]);

        // Content plugin omitting 'section' should auto-categorize into CONTENT above Media
        $event->addMenuItem([
            'title' => 'Partner Stories',
            'route' => 'admin.partner-stories',
            'url' => '/ctrlpanel/partner-stories',
            'icon' => 'smart_display',
            'is_active' => true,
            'source' => 'plugin:partner-stories',
        ]);

        // Site utility plugin declaring 'SITE & TOOLS' should auto-categorize into SITE & TOOLS
        $event->addMenuItem([
            'title' => 'Navigation Menus',
            'route' => 'admin.csi-menus',
            'url' => '/ctrlpanel/navigation-menus',
            'icon' => 'menu',
            'is_active' => true,
            'source' => 'plugin:csi-menus',
            'section' => 'SITE & TOOLS',
            'order' => 10,
        ]);
    });

    $items = app(AdminMenuBuilder::class)->getUnifiedMenuList();

    // 1. Verify zero legacy PLUGINS sections and contiguous section headers (never repeating)
    $seenTransitions = [];
    $prevSec = null;
    foreach ($items as $item) {
        expect($item['section'])->not->toBe('PLUGINS');
        if ($item['section'] !== $prevSec) {
            $seenTransitions[] = $item['section'];
            $prevSec = $item['section'];
        }
    }

    expect($seenTransitions)->toBe([
        AdminMenuBuilder::SECTION_MAIN,
        AdminMenuBuilder::SECTION_CONTENT,
        AdminMenuBuilder::SECTION_SITE_TOOLS,
        AdminMenuBuilder::SECTION_SYSTEM,
    ]);

    // 2. Verify CONTENT ordering: Pages -> Posts -> CPTs -> Content Plugins -> Media (bottom of CONTENT)
    $contentKeys = array_values(array_map(
        fn (array $i) => $i['key'],
        array_filter($items, fn (array $i) => $i['section'] === AdminMenuBuilder::SECTION_CONTENT)
    ));

    expect($contentKeys[0])->toBe('core:2')
        ->and($contentKeys)->toContain('plugin:posts')
        ->and($contentKeys)->toContain('cpt:solutions')
        ->and($contentKeys)->toContain('plugin:partner-stories')
        ->and(end($contentKeys))->toBe('builtin:media');

    // 3. Verify SITE & TOOLS contains Navigation Menus, Form Builder, SEO & GEO, Appearance
    $siteToolKeys = array_values(array_map(
        fn (array $i) => $i['key'],
        array_filter($items, fn (array $i) => $i['section'] === AdminMenuBuilder::SECTION_SITE_TOOLS)
    ));

    expect($siteToolKeys[0])->toBe('plugin:csi-menus')
        ->and($siteToolKeys)->toContain('builtin:form-builder')
        ->and($siteToolKeys)->toContain('builtin:seo')
        ->and($siteToolKeys)->toContain('core:10');
});

test('stale custom sidebar order with legacy PLUGINS section and newly added CPT never splits CONTENT into two headers', function () {
    Setting::set('admin_sidebar_custom_order', [
        'SECTION:MAIN',
        'core:1',
        'SECTION:CONTENT',
        'core:2',
        'builtin:media',
        'SECTION:PLUGINS',
        'plugin:posts',
        'plugin:google-site-kit',
        'SECTION:SYSTEM',
        'builtin:seo',
        'builtin:settings',
    ]);

    // Newly created CPT not present in admin_sidebar_custom_order
    CustomPostType::create([
        'name' => 'Client Insights',
        'singular_label' => 'Client Insight',
        'plural_label' => 'Client Insights',
        'slug' => 'client_insight',
        'icon' => 'reviews',
        'show_in_menu' => true,
        'is_active' => true,
    ]);

    Event::listen(RenderAdminMenu::class, function (RenderAdminMenu $event) {
        $event->addMenuItem([
            'title' => 'Posts',
            'route' => 'admin.posts',
            'url' => '/ctrlpanel/posts',
            'is_active' => true,
            'source' => 'plugin:posts',
            'section' => 'CONTENT',
        ]);
        $event->addMenuItem([
            'title' => 'Site Kit',
            'route' => 'admin.google-site-kit.index',
            'url' => '/ctrlpanel/site-kit',
            'is_active' => true,
            'source' => 'plugin:google-site-kit',
            'section' => 'SITE & TOOLS',
        ]);
    });

    $items = app(AdminMenuBuilder::class)->getUnifiedMenuList();

    $transitions = [];
    $prev = null;
    foreach ($items as $item) {
        if ($item['section'] !== $prev) {
            $transitions[] = $item['section'];
            $prev = $item['section'];
        }
    }

    // No section appears more than once!
    expect($transitions)->toBe(array_values(array_unique($transitions)))
        ->and($transitions)->not->toContain('PLUGINS');

    $byKey = collect($items)->keyBy('key');
    expect($byKey['plugin:posts']['section'])->toBe(AdminMenuBuilder::SECTION_CONTENT)
        ->and($byKey['plugin:google-site-kit']['section'])->toBe(AdminMenuBuilder::SECTION_SITE_TOOLS)
        ->and($byKey['cpt:client_insight']['section'])->toBe(AdminMenuBuilder::SECTION_CONTENT);

    // Newly added CPT slots above Media inside CONTENT
    $contentKeys = array_values(array_map(
        fn (array $i) => $i['key'],
        array_filter($items, fn (array $i) => $i['section'] === AdminMenuBuilder::SECTION_CONTENT)
    ));
    expect(array_search('cpt:client_insight', $contentKeys, true))
        ->toBeLessThan(array_search('builtin:media', $contentKeys, true));
});

test('menu customizer page renders HTTP 200 with all 4 sections and saves reorder payload', function () {
    $role = Role::create([
        'name' => 'Super Admin',
        'slug' => 'super-admin',
        'is_super_admin' => true,
    ]);
    $user = User::factory()->create();
    $user->assignRole($role);
    $this->actingAs($user);

    $response = $this->get(route('admin.menus.index'));
    $response->assertOk();
    $response->assertSee('MAIN');
    $response->assertSee('CONTENT');
    $response->assertSee('SITE &amp; TOOLS', false);
    $response->assertSee('SYSTEM');

    $reorderResponse = $this->postJson(route('admin.menus.reorder'), [
        'order' => [
            'SECTION:MAIN',
            'core:1',
            'SECTION:CONTENT',
            'core:2',
            'builtin:media',
            'SECTION:SITE & TOOLS',
            'builtin:form-builder',
            'builtin:seo',
            'core:10',
            'SECTION:SYSTEM',
            'builtin:settings',
        ],
    ]);
    $reorderResponse->assertOk();
});
