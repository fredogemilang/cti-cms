<?php

namespace App\Services;

use App\Events\RenderAdminMenu;
use App\Models\CustomPostType;
use App\Models\MenuItem;
use App\Models\Plugin;
use App\Models\Setting;
use App\Support\Filter;

/**
 * Service for building the admin sidebar menu.
 *
 * All menu items — core DB entries, CPTs, plugins, and built-in features —
 * are registered through getUnifiedMenuList() using a standardized data contract.
 *
 * The sidebar template (sidebar-new.blade.php) renders items generically
 * using a single component, so adding a new menu item here automatically
 * makes it appear in both the sidebar and the Menu Customizer.
 *
 * @see RenderAdminMenu  Plugin hook for registering menu items
 * @see resources/views/components/admin/sidebar-item.blade.php  Generic renderer
 */
class AdminMenuBuilder
{
    public const SECTION_MAIN = 'MAIN';

    public const SECTION_CONTENT = 'CONTENT';

    public const SECTION_SITE_TOOLS = 'SITE & TOOLS';

    public const SECTION_SYSTEM = 'SYSTEM';

    /**
     * Canonical sidebar section sequence. Sections always render in this order
     * and never repeat.
     *
     * @var array<int, string>
     */
    public const SECTIONS = [
        self::SECTION_MAIN,
        self::SECTION_CONTENT,
        self::SECTION_SITE_TOOLS,
        self::SECTION_SYSTEM,
    ];

    /**
     * Normalize any raw or legacy section label into one of the 4 canonical sections.
     * Legacy 'PLUGINS' values fall back to $fallback (e.g. 'CONTENT' or 'SITE & TOOLS').
     */
    public static function normalizeSection(?string $section, string $fallback = self::SECTION_CONTENT): string
    {
        $cleanFallback = in_array($fallback, self::SECTIONS, true) ? $fallback : self::SECTION_CONTENT;
        if ($section === null) {
            return $cleanFallback;
        }

        $normalized = strtoupper(trim(html_entity_decode($section, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return match ($normalized) {
            'MAIN' => self::SECTION_MAIN,
            'CONTENT' => self::SECTION_CONTENT,
            'SITE & TOOLS', 'SITE_TOOLS', 'SITE', 'TOOLS', 'SITE & TOOL', 'MARKETING' => self::SECTION_SITE_TOOLS,
            'SYSTEM' => self::SECTION_SYSTEM,
            default => $cleanFallback,
        };
    }

    /**
     * Return canonical numeric sort rank (0..3) for a section header.
     */
    public static function sectionIndex(?string $section): int
    {
        $normalized = self::normalizeSection($section);
        $idx = array_search($normalized, self::SECTIONS, true);

        return $idx === false ? 1 : $idx;
    }

    /**
     * Read optional "menu_section" from a plugin's plugin.json manifest.
     */
    protected function getPluginManifestSection(string $pluginSlug): ?string
    {
        if ($pluginSlug === '') {
            return null;
        }

        $manifestPath = base_path("plugins/{$pluginSlug}/plugin.json");
        if (! is_file($manifestPath)) {
            return null;
        }

        $decoded = json_decode((string) file_get_contents($manifestPath), true);
        if (! is_array($decoded)) {
            return null;
        }

        $raw = $decoded['menu_section'] ?? ($decoded['admin_menu']['section'] ?? null);

        return is_string($raw) && trim($raw) !== '' ? trim($raw) : null;
    }

    /**
     * Build the complete admin menu (legacy method used by filterByPermissions).
     *
     * @return array Menu items including core and plugin items
     */
    public function build(): array
    {
        $coreItems = $this->getCoreMenuItems();
        $event = new RenderAdminMenu;
        $event->addMenuItems($coreItems);
        event($event);

        return $this->filterByPermissions($event->getMenuItems());
    }

    /**
     * Get core menu items from the menu_items table.
     */
    protected function getCoreMenuItems(): array
    {
        $menuItems = MenuItem::whereNull('parent_id')
            ->orderBy('order')
            ->with('children')
            ->get();

        return $this->formatMenuItems($menuItems);
    }

    /**
     * Format menu items from Eloquent models to array format.
     */
    protected function formatMenuItems($items): array
    {
        return $items->map(function ($item) {
            return [
                'title' => $item->title,
                'route' => $item->route,
                'url' => $item->url,
                'icon' => $item->icon,
                'permission' => $item->permission,
                'is_active' => $item->is_active,
                'source' => 'core',
                'children' => $item->children->isNotEmpty()
                    ? $this->formatMenuItems($item->children)
                    : [],
            ];
        })->toArray();
    }

    /**
     * Filter menu items based on current user's permissions.
     */
    protected function filterByPermissions(array $items): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        if ($user->isSuperAdmin()) {
            return array_filter($items, fn ($item) => $item['is_active'] ?? true);
        }

        return array_filter($items, function ($item) use ($user) {
            if (! ($item['is_active'] ?? true)) {
                return false;
            }
            if (empty($item['permission'])) {
                return true;
            }

            return $user->hasPermission($item['permission']);
        });
    }

    /**
     * Get menu items for a specific plugin.
     */
    public function getPluginMenuItems(string $pluginSlug): array
    {
        return collect($this->build())
            ->filter(fn ($item) => ($item['source'] ?? 'core') === "plugin:{$pluginSlug}")
            ->values()
            ->toArray();
    }

    /**
     * Get unified list of all menu items with standardized data contract.
     *
     * Every item in the returned array follows this contract:
     *
     *   'key'                => string   Unique identifier (e.g. 'core:1', 'cpt:posts', 'builtin:forms')
     *   'title'              => string   Display name
     *   'icon'               => string   Material Symbols icon name
     *   'permission'         => ?string  Required permission (null = visible to all authenticated)
     *   'source'             => string   'core'|'cpt'|'plugin' — determines Menu Customizer badge color
     *   'source_label'       => string   Badge text for Menu Customizer
     *   'section'            => string   'MAIN'|'CONTENT'|'SITE & TOOLS'|'SYSTEM'
     *   'is_active'          => bool     Visibility toggle
     *   'activeRoutePattern' => string   Route pattern(s) for sidebar active state (pipe-separated)
     *   'url'                => ?string  Direct URL (used by plugins; core items use route())
     *   'children'           => array    Child menu items, each with:
     *       'title'              => string
     *       'route'              => string   Named route
     *       'routeParams'        => array    Route parameters (default [])
     *       'permission'         => ?string  Per-child permission
     *       'activeRoutePattern' => ?string  Override active check (defaults to 'route')
     *
     * @return array<int, array>
     */
    public function getUnifiedMenuList(): array
    {
        $defaultSectionMap = [
            'core:1' => self::SECTION_MAIN,
            'core:2' => self::SECTION_CONTENT,
            'plugin:posts' => self::SECTION_CONTENT,
            'builtin:media' => self::SECTION_CONTENT,
            'builtin:form-builder' => self::SECTION_SITE_TOOLS,
            'builtin:seo' => self::SECTION_SITE_TOOLS,
            'plugin:google-site-kit' => self::SECTION_SITE_TOOLS,
            'core:10' => self::SECTION_SITE_TOOLS,
            'builtin:cpt-manager' => self::SECTION_SYSTEM,
            'builtin:plugins-manager' => self::SECTION_SYSTEM,
            'core:5' => self::SECTION_SYSTEM,
            'core:9' => self::SECTION_SYSTEM,
            'builtin:activity-log' => self::SECTION_SYSTEM,
            'builtin:ai-mcp' => self::SECTION_SYSTEM,
            'builtin:settings' => self::SECTION_SYSTEM,
        ];
        // Themes/plugins can place their own items (e.g. 'cpt:{slug}' => 'CONTENT').
        $defaultSectionMap = (array) Filter::apply('admin_menu.default_sections', $defaultSectionMap);

        $defaultRankMap = [
            // MAIN
            'core:1' => 10,
            // CONTENT (Pages -> Posts -> CPTs [100..] -> Content Plugins [200..] -> Media [900])
            'core:2' => 10,
            'plugin:posts' => 20,
            'builtin:media' => 900,
            // SITE & TOOLS (Site Plugins [10.. / 200..] -> Form Builder -> SEO & GEO -> Site Kit -> Appearance)
            'builtin:form-builder' => 20,
            'builtin:seo' => 30,
            'plugin:google-site-kit' => 40,
            'core:10' => 50,
            // SYSTEM (CPT Manager -> Plugins Manager -> Users -> Menu Customizer -> Activity Log -> AI & MCP -> Settings [900])
            'builtin:cpt-manager' => 10,
            'builtin:plugins-manager' => 20,
            'core:5' => 30,
            'core:9' => 40,
            'builtin:activity-log' => 50,
            'builtin:ai-mcp' => 60,
            'builtin:settings' => 900,
        ];

        $customOrder = Setting::get('admin_sidebar_custom_order', []);
        $dynamicSectionMap = [];

        if (! empty($customOrder) && is_array($customOrder)) {
            $currSec = self::SECTION_MAIN;
            foreach ($customOrder as $entry) {
                if (! is_string($entry)) {
                    continue;
                }
                if (str_starts_with($entry, 'SECTION:')) {
                    $rawSec = strtoupper(trim(substr($entry, strlen('SECTION:'))));
                    // Dissolve deprecated 'PLUGINS' section so items inherit their intrinsic section
                    $currSec = $rawSec === 'PLUGINS' ? null : self::normalizeSection($rawSec, self::SECTION_CONTENT);
                } elseif ($currSec !== null) {
                    $dynamicSectionMap[$entry] = $currSec;
                }
            }
        }

        // 1. Core menu items from DB — enriched with rendering metadata
        $coreItemsMeta = $this->getCoreItemsMeta();

        $coreItems = MenuItem::whereNull('parent_id')
            ->orderBy('order')
            ->with('children')
            ->get()
            ->values()
            ->map(function (MenuItem $m, int $idx) use ($defaultSectionMap, $dynamicSectionMap, $defaultRankMap, $coreItemsMeta) {
                $key = 'core:'.$m->id;
                $intrinsicSection = isset($defaultSectionMap[$key])
                    ? self::normalizeSection((string) $defaultSectionMap[$key], self::SECTION_SYSTEM)
                    : ($m->id == 1 ? self::SECTION_MAIN : self::SECTION_SYSTEM);
                $section = $dynamicSectionMap[$key] ?? $intrinsicSection;
                $meta = $coreItemsMeta[$m->id] ?? [];

                // Use metadata children if defined (overrides DB children)
                $children = [];
                if (! empty($meta['children'])) {
                    $children = $meta['children'];
                } else {
                    $children = $m->children->map(fn ($c) => [
                        'title' => $c->getAttribute('title'),
                        'route' => $c->getAttribute('route'),
                        'routeParams' => [],
                        'permission' => $c->getAttribute('permission'),
                        'activeRoutePattern' => $c->getAttribute('route'),
                    ])->toArray();
                }

                return [
                    'key' => $key,
                    'id' => $m->id,
                    'title' => $meta['title'] ?? $m->title,
                    'icon' => $meta['icon'] ?? ($m->icon === 'users' ? 'group' : $m->icon),
                    'permission' => $meta['permission'] ?? $m->permission,
                    'is_active' => $m->is_active,
                    'source' => 'core',
                    'source_label' => 'Core System',
                    'section' => $section,
                    '_default_rank' => $defaultRankMap[$key] ?? (200 + $idx),
                    'activeRoutePattern' => $meta['activeRoutePattern'] ?? $m->route ?? '',
                    'url' => ! empty($m->route) ? route($m->route) : null,
                    'children' => $children,
                ];
            })->toArray();

        // 2. CPT menu items (auto-categorized into CONTENT above Media)
        $cptItems = CustomPostType::active()->inMenu()->get()->values()->map(function ($cpt, int $idx) use ($defaultSectionMap, $dynamicSectionMap, $defaultRankMap) {
            $taxonomies = $cpt->taxonomies();
            $children = [
                [
                    'title' => 'All '.$cpt->plural_label,
                    'route' => 'admin.cpt.entries.index',
                    'routeParams' => ['postTypeSlug' => $cpt->slug],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.cpt.entries.index|admin.cpt.entries.edit',
                ],
                [
                    'title' => 'Add '.$cpt->singular_label,
                    'route' => 'admin.cpt.entries.create',
                    'routeParams' => ['postTypeSlug' => $cpt->slug],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.cpt.entries.create',
                ],
                [
                    'title' => 'Menu Order',
                    'route' => 'admin.cpt.entries.reorder',
                    'routeParams' => ['postTypeSlug' => $cpt->slug],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.cpt.entries.reorder',
                ],
            ];

            foreach ($taxonomies as $tax) {
                $children[] = [
                    'title' => $tax->plural_label,
                    'route' => 'admin.taxonomies.terms.index',
                    'routeParams' => ['taxonomy' => $tax->id],
                    'permission' => null,
                    'activeRoutePattern' => null,
                ];
            }

            $key = 'cpt:'.$cpt->slug;
            $intrinsicSection = isset($defaultSectionMap[$key])
                ? self::normalizeSection((string) $defaultSectionMap[$key], self::SECTION_CONTENT)
                : self::SECTION_CONTENT;
            $section = $dynamicSectionMap[$key] ?? $intrinsicSection;

            return [
                'key' => $key,
                'title' => $cpt->plural_label,
                'slug' => $cpt->slug,
                'icon' => $cpt->icon ?? 'article',
                'permission' => null,
                'source' => 'cpt',
                'source_label' => 'Content (CPT)',
                'section' => $section,
                '_default_rank' => $defaultRankMap[$key] ?? (100 + $idx),
                'is_active' => true,
                'activeRoutePattern' => null,
                'children' => $children,
            ];
        })->toArray();

        // 3. Plugin menu items (auto-categorized via item 'section', plugin.json 'menu_section', or default 'CONTENT')
        $pluginEvent = new RenderAdminMenu;
        event($pluginEvent);
        $rawPluginItems = auth()->check()
            ? $this->filterByPermissions($pluginEvent->getMenuItems())
            : array_filter($pluginEvent->getMenuItems(), fn ($item) => $item['is_active'] ?? true);

        $pluginItems = collect($rawPluginItems)
            ->filter(fn ($item) => str_starts_with($item['source'] ?? '', 'plugin:'))
            ->values()
            ->map(function ($p, int $idx) use ($defaultSectionMap, $dynamicSectionMap, $defaultRankMap) {
                $key = $p['source'];
                $pluginSlug = substr($key, strlen('plugin:'));
                $declaredSection = $p['section'] ?? $this->getPluginManifestSection($pluginSlug);

                $intrinsicSection = $declaredSection !== null
                    ? self::normalizeSection((string) $declaredSection, self::SECTION_CONTENT)
                    : (isset($defaultSectionMap[$key])
                        ? self::normalizeSection((string) $defaultSectionMap[$key], self::SECTION_CONTENT)
                        : self::SECTION_CONTENT);

                $section = $dynamicSectionMap[$key] ?? $intrinsicSection;

                $children = [];
                foreach ($p['children'] ?? [] as $child) {
                    $children[] = [
                        'title' => $child['title'],
                        'route' => $child['route'] ?? null,
                        'routeParams' => $child['params'] ?? [],
                        'permission' => $child['permission'] ?? null,
                        'activeRoutePattern' => $child['activeRoutePattern'] ?? ($child['route'] ?? null),
                        'url' => $child['url'] ?? null,
                    ];
                }

                $defaultRank = isset($p['order']) && is_numeric($p['order'])
                    ? (int) $p['order']
                    : ($defaultRankMap[$key] ?? (200 + $idx));

                return [
                    'key' => $key,
                    'title' => $p['title'],
                    'icon' => $p['icon'] ?? 'extension',
                    'permission' => $p['permission'] ?? null,
                    'source' => 'plugin',
                    'source_label' => 'Plugin: '.$pluginSlug,
                    'section' => $section,
                    '_default_rank' => $defaultRank,
                    'is_active' => $p['is_active'] ?? true,
                    'activeRoutePattern' => $p['activeRoutePattern'] ?? ($p['route'] ?? ''),
                    'url' => $p['url'] ?? null,
                    'children' => $children,
                ];
            })
            ->values()
            ->toArray();

        // 4. Built-in items (Media, Form Builder, SEO & GEO, CPT Manager, Plugins Manager, Activity Log, AI & MCP, Settings)
        $effectiveBuiltinSections = array_merge($defaultSectionMap, $dynamicSectionMap);
        $builtinItems = array_map(function (array $item) use ($defaultRankMap) {
            $key = $item['key'] ?? '';
            $item['section'] = self::normalizeSection($item['section'] ?? null, self::SECTION_SYSTEM);
            $item['_default_rank'] = $defaultRankMap[$key] ?? 500;

            return $item;
        }, $this->getBuiltinItems($effectiveBuiltinSections));

        $unified = array_merge($coreItems, $cptItems, $pluginItems, $builtinItems);

        return $this->sortItemsByCustomOrder($unified);
    }

    /**
     * Metadata overrides for core DB menu items.
     *
     * These define the rendering details (routes, children, permissions, active patterns)
     * that cannot be stored in the simple menu_items DB table.
     *
     * To add a new core menu item:
     *   1. Add the menu_item row in the DB
     *   2. Add its rendering metadata here
     *   3. It automatically appears in the sidebar and Menu Customizer
     */
    protected function getCoreItemsMeta(): array
    {
        return [
            // Dashboard (core:1) — no children, simple link
            1 => [
                'icon' => 'dashboard',
                'permission' => 'dashboard.view',
                'activeRoutePattern' => 'admin.dashboard',
                'children' => [],
            ],

            // Pages (core:2)
            2 => [
                'icon' => 'article',
                'permission' => 'pages.view',
                'activeRoutePattern' => 'admin.pages.*',
                'children' => [
                    [
                        'title' => 'All Pages',
                        'route' => 'admin.pages.index',
                        'routeParams' => [],
                        'permission' => null,
                        'activeRoutePattern' => 'admin.pages.index|admin.pages.edit|admin.pages.show',
                    ],
                    [
                        'title' => 'Add Page',
                        'route' => 'admin.pages.create',
                        'routeParams' => [],
                        'permission' => 'pages.create',
                        'activeRoutePattern' => 'admin.pages.create',
                    ],
                ],
            ],

            // User Management (core:5)
            5 => [
                'title' => 'User',
                'icon' => 'group',
                'permission' => 'users.view',
                'activeRoutePattern' => 'admin.users.*|admin.profile.*|admin.role-permission.*|admin.roles.*',
                'children' => [
                    [
                        'title' => 'All Users',
                        'route' => 'admin.users.index',
                        'routeParams' => [],
                        'permission' => 'users.view',
                        'activeRoutePattern' => 'admin.users.index|admin.users.edit|admin.users.show',
                    ],
                    [
                        'title' => 'Add User',
                        'route' => 'admin.users.create',
                        'routeParams' => [],
                        'permission' => 'users.create',
                        'activeRoutePattern' => 'admin.users.create',
                    ],
                    [
                        'title' => 'Profile',
                        'route' => 'admin.profile.index',
                        'routeParams' => [],
                        'permission' => null,
                        'activeRoutePattern' => 'admin.profile.*',
                    ],
                    [
                        'title' => 'Role & Permission',
                        'route' => 'admin.role-permission.index',
                        'routeParams' => [],
                        'permission' => 'roles.view',
                        'activeRoutePattern' => 'admin.role-permission.*|admin.roles.*',
                    ],
                    [
                        'title' => 'API Tokens',
                        'route' => 'admin.api-tokens.index',
                        'routeParams' => [],
                        'permission' => 'api-tokens.view',
                        'activeRoutePattern' => 'admin.api-tokens.*',
                    ],
                ],
            ],

            // Menu Customizer (core:9) — no children, simple link
            9 => [
                'icon' => 'reorder',
                'title' => 'Menu Customizer',
                'permission' => 'menus.view',
                'activeRoutePattern' => 'admin.menus.*',
                'children' => [],
            ],

            // Appearance (core:10)
            10 => [
                'icon' => 'palette',
                'permission' => 'themes.view',
                'activeRoutePattern' => 'admin.themes.*',
                'children' => [
                    [
                        'title' => 'Themes',
                        'route' => 'admin.themes.index',
                        'routeParams' => [],
                        'permission' => null,
                        'activeRoutePattern' => 'admin.themes.*',
                    ],
                ],
            ],
        ];
    }

    /**
     * Built-in system items that are not stored in DB and not plugins.
     *
     * To add a new built-in menu item:
     *   1. Add the item array here
     *   2. Add its key to the $defaultSectionMap in getUnifiedMenuList()
     *   3. Add its key to the $defaultOrderKeys in sortItemsByCustomOrder()
     *   4. It automatically appears in the sidebar and Menu Customizer
     */
    protected function getBuiltinItems(array $activeSectionMap): array
    {
        $items = [];

        // Media
        $items[] = [
            'key' => 'builtin:media',
            'title' => 'Media',
            'icon' => 'perm_media',
            'permission' => 'media.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:media'] ?? 'CONTENT',
            'is_active' => true,
            'activeRoutePattern' => 'admin.media.*',
            'children' => [
                [
                    'title' => 'All Media',
                    'route' => 'admin.media.index',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.media.index|admin.media.edit|admin.media.show',
                ],
                [
                    'title' => 'Add Media',
                    'route' => 'admin.media.create',
                    'routeParams' => [],
                    'permission' => 'media.upload',
                    'activeRoutePattern' => 'admin.media.create',
                ],
            ],
        ];

        // Form Builder
        $items[] = [
            'key' => 'builtin:form-builder',
            'title' => 'Form Builder',
            'icon' => 'dynamic_form',
            'permission' => 'forms.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:form-builder'] ?? self::SECTION_SITE_TOOLS,
            'is_active' => true,
            'activeRoutePattern' => 'admin.forms.*',
            'children' => [
                [
                    'title' => 'All Forms',
                    'route' => 'admin.forms.index',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.forms.index|admin.forms.edit|admin.forms.builder|admin.forms.entries.*',
                ],
                [
                    'title' => 'Create Form',
                    'route' => 'admin.forms.create',
                    'routeParams' => [],
                    'permission' => 'forms.create',
                    'activeRoutePattern' => 'admin.forms.create',
                ],
                [
                    'title' => 'Form Assignments',
                    'route' => 'admin.forms.assignments',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.forms.assignments',
                ],
                [
                    'title' => 'Webhooks',
                    'route' => 'admin.webhooks.index',
                    'routeParams' => [],
                    'permission' => 'webhooks.view',
                    'activeRoutePattern' => 'admin.webhooks.*',
                ],
            ],
        ];

        // CPT Manager
        $items[] = [
            'key' => 'builtin:cpt-manager',
            'title' => 'CPT Manager',
            'icon' => 'layers',
            'permission' => 'cpt.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:cpt-manager'] ?? 'SYSTEM',
            'is_active' => true,
            'activeRoutePattern' => 'admin.cpt.index|admin.cpt.create|admin.cpt.edit|admin.taxonomies.*',
            'children' => [
                [
                    'title' => 'Post Types',
                    'route' => 'admin.cpt.index',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.cpt.index|admin.cpt.create|admin.cpt.edit',
                ],
                [
                    'title' => 'Taxonomies',
                    'route' => 'admin.taxonomies.index',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.taxonomies.index|admin.taxonomies.create|admin.taxonomies.edit',
                ],
            ],
        ];

        // SEO & GEO
        $items[] = [
            'key' => 'builtin:seo',
            'title' => 'SEO & GEO',
            'icon' => 'travel_explore',
            'permission' => 'settings.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:seo'] ?? self::SECTION_SITE_TOOLS,
            'is_active' => true,
            'activeRoutePattern' => 'admin.seo.*',
            'children' => [
                [
                    'title' => 'Overview',
                    'route' => 'admin.seo.index',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.seo.index',
                ],
                [
                    'title' => 'General Settings',
                    'route' => 'admin.seo.settings',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.seo.settings',
                ],
                [
                    'title' => 'Instant Indexing',
                    'route' => 'admin.seo.indexnow',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.seo.indexnow',
                ],
                [
                    'title' => 'Redirects',
                    'route' => 'admin.seo.redirects',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.seo.redirects',
                ],
                [
                    'title' => 'Bulk Editor',
                    'route' => 'admin.seo.bulk-editor',
                    'routeParams' => [],
                    'permission' => null,
                    'activeRoutePattern' => 'admin.seo.bulk-editor',
                ],
            ],
        ];

        // Plugins Manager
        $items[] = [
            'key' => 'builtin:plugins-manager',
            'title' => 'Plugins Manager',
            'icon' => 'extension',
            'permission' => 'plugins.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:plugins-manager'] ?? 'SYSTEM',
            'is_active' => true,
            'activeRoutePattern' => 'admin.plugins.*',
            'url' => route('admin.plugins.index'),
            'children' => [],
        ];

        // Activity Log
        $items[] = [
            'key' => 'builtin:activity-log',
            'title' => 'Activity Log',
            'icon' => 'history',
            'permission' => 'activity.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:activity-log'] ?? 'SYSTEM',
            'is_active' => true,
            'activeRoutePattern' => 'admin.activity.*',
            'url' => route('admin.activity.index'),
            'children' => [],
        ];

        // AI & MCP Integration
        $items[] = [
            'key' => 'builtin:ai-mcp',
            'title' => 'AI & MCP',
            'icon' => 'smart_toy',
            'permission' => 'settings.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:ai-mcp'] ?? 'SYSTEM',
            'is_active' => true,
            'activeRoutePattern' => 'admin.ai-settings.*',
            'url' => route('admin.ai-settings.index'),
            'children' => [],
        ];

        // Settings — children are dynamic from SettingsRegistry
        $settingsGroups = app(SettingsRegistry::class)->groups();
        $settingsChildren = [];
        foreach ($settingsGroups as $sg) {
            $settingsChildren[] = [
                'title' => $sg['label'],
                'route' => 'admin.settings.show',
                'routeParams' => ['group' => $sg['slug']],
                'permission' => $sg['permission'] ?? 'settings.view',
                'activeRoutePattern' => null,
                '_settingsSlug' => $sg['slug'],
            ];
        }

        $items[] = [
            'key' => 'builtin:settings',
            'title' => 'Settings',
            'icon' => 'settings',
            'permission' => 'settings.view',
            'source' => 'core',
            'source_label' => 'Core System',
            'section' => $activeSectionMap['builtin:settings'] ?? 'SYSTEM',
            'is_active' => true,
            'activeRoutePattern' => 'admin.settings.*',
            'children' => $settingsChildren,
        ];

        return $items;
    }

    /**
     * Sort menu items primarily by canonical section order (MAIN -> CONTENT -> SITE & TOOLS -> SYSTEM)
     * so section headers can never fragment or repeat, and secondarily by custom or intrinsic item rank.
     */
    public function sortItemsByCustomOrder(array $items): array
    {
        foreach ($items as &$item) {
            $item['section'] = self::normalizeSection($item['section'] ?? null, self::SECTION_CONTENT);
        }
        unset($item);

        $customOrder = Setting::get('admin_sidebar_custom_order', []);
        $hasCustomOrder = ! empty($customOrder) && is_array($customOrder);

        if ($hasCustomOrder) {
            $itemKeysOnly = array_values(array_filter(
                $customOrder,
                fn ($k) => is_string($k) && ! str_starts_with($k, 'SECTION:')
            ));
            $orderMap = array_flip($itemKeysOnly);

            $mediaPos = $orderMap['builtin:media'] ?? null;
            $settingsPos = $orderMap['builtin:settings'] ?? null;

            $computeWithinSectionScore = function (array $entry) use ($orderMap, $mediaPos, $settingsPos): float {
                $key = $entry['key'] ?? $entry['source'] ?? '';
                if (isset($orderMap[$key])) {
                    return (float) ($orderMap[$key] * 100);
                }

                $defaultRank = (int) ($entry['_default_rank'] ?? 500);
                $sec = $entry['section'] ?? self::SECTION_CONTENT;

                // Keep newly added CPTs / Content plugins above Media when Media is pinned in CONTENT
                if ($sec === self::SECTION_CONTENT && $mediaPos !== null && $key !== 'builtin:media') {
                    return ($mediaPos * 100) - 50 + ($defaultRank / 1000);
                }
                if ($sec === self::SECTION_SYSTEM && $settingsPos !== null && $key !== 'builtin:settings') {
                    return ($settingsPos * 100) - 50 + ($defaultRank / 1000);
                }

                return 900000.0 + $defaultRank;
            };
        } else {
            $filteredKeys = (array) Filter::apply('admin_menu.default_order', []);
            $filterMap = ! empty($filteredKeys) ? array_flip(array_values($filteredKeys)) : [];

            $computeWithinSectionScore = function (array $entry) use ($filterMap): float {
                $key = $entry['key'] ?? $entry['source'] ?? '';
                if (isset($filterMap[$key])) {
                    return (float) ($filterMap[$key] * 100);
                }

                return (float) ($entry['_default_rank'] ?? 500);
            };
        }

        usort($items, function (array $a, array $b) use ($computeWithinSectionScore): int {
            $secCmp = self::sectionIndex($a['section'] ?? null) <=> self::sectionIndex($b['section'] ?? null);
            if ($secCmp !== 0) {
                return $secCmp;
            }

            $scoreCmp = $computeWithinSectionScore($a) <=> $computeWithinSectionScore($b);
            if ($scoreCmp !== 0) {
                return $scoreCmp;
            }

            return strnatcasecmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
        });

        return array_values(array_map(function (array $entry): array {
            unset($entry['_default_rank']);

            return $entry;
        }, $items));
    }
}
