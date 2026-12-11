<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FormController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PluginController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SiteHealthController;
use App\Http\Controllers\Admin\ThemesController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\DeferredSectionController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndexNowController;
use App\Http\Controllers\LlmsTxtController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SchemaAggregatorController;
use App\Http\Controllers\SchemaManifestController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SitemapStyleController;
use App\Livewire\Admin\Redirects\RedirectTable;
use App\Livewire\Admin\Seo\SeoBulkEditor;
use App\Livewire\Admin\Seo\SeoGeneralSettings;
use App\Livewire\Admin\Seo\SeoIndexNow;
use App\Livewire\Admin\Seo\SeoOverview;
use App\Livewire\Admin\Tools\BackupManager;
use App\Models\CustomPostType;
use App\Models\CustomTaxonomy;
use App\Services\SettingsRegistry;
use Illuminate\Support\Facades\Route;

// Get admin path from config
$adminPath = config('admin.path', 'admin');

// Public homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Deferred AJAX sections (loaded after initial page paint)
Route::get('/_deferred/{section}', [DeferredSectionController::class, 'show'])->name('deferred.section');

// Localized homepage (e.g. /id)
try {
    $allLocales = array_filter(array_map('trim', explode(',', (string) setting('available_locales', 'id,en'))));
    $defaultLocale = setting('default_locale', config('app.locale', 'en'));
} catch (Throwable $e) {
    $allLocales = ['id', 'en'];
    $defaultLocale = 'en';
}
$nonDefaultLocales = array_values(array_filter($allLocales, fn ($l) => $l !== $defaultLocale));

if (! empty($nonDefaultLocales)) {
    $localePattern = implode('|', array_map('preg_quote', $nonDefaultLocales));
    Route::get('/{locale}', [HomeController::class, 'index'])
        ->where('locale', $localePattern)
        ->name('locale.home');
}

// Public Site Search
Route::get('/search', [SearchController::class, 'index'])->name('search');
if (! empty($nonDefaultLocales)) {
    Route::get('/{locale}/search', [SearchController::class, 'index'])
        ->where('locale', $localePattern)
        ->name('locale.search');
}

// Public Language Switcher
Route::get('/lang/{locale}', function (\Illuminate\Http\Request $request, string $locale) {
    $available = available_locales();
    if (in_array($locale, $available, true)) {
        session(['locale' => $locale]);
        cookie()->queue('locale', $locale, 60 * 24 * 365);
        app()->setLocale($locale);

        if ($request->filled('redirect')) {
            $target = $request->query('redirect');
            $parsed = parse_url($target);
            $targetHost = $parsed['host'] ?? '';
            if ($targetHost === '' || $targetHost === $request->getHost()) {
                return redirect($target);
            }
        }

        $referer = $request->headers->get('referer');
        if ($referer) {
            $parsed = parse_url($referer);
            $refererHost = $parsed['host'] ?? '';
            if ($refererHost === '' || $refererHost === $request->getHost()) {
                $path = $parsed['path'] ?? '/';
                if (! str_contains($path, '/lang/')) {
                    $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                    return redirect($path.$query);
                }
            }
        }

        return redirect(url('/'));
    }

    return redirect()->back(fallback: url('/'));
})->name('locale.switch');

// Industry and Subcase slug translations between EN and ID
$industrySlugMap = [
    // 9 Main Industries
    'manufacture' => 'manufaktur',
    'multifinance' => 'pembiayaan',
    'distribution' => 'distribusi',
    'mining' => 'pertambangan',
    'plantation' => 'perkebunan',
    'fmcg' => 'fmcg',
    'retail' => 'ritel',
    'education' => 'pendidikan',
    'agriculture' => 'pertanian',
    'financial-services' => 'pembiayaan',

    // 11 Specific Sub-cases
    'customer-visits-for-multifinance-sales' => 'kunjungan-pelanggan-sales-pembiayaan',
    'internal-audits-in-multifinance' => 'audit-internal-pembiayaan',
    'digital-promotions-in-fmcg' => 'promosi-digital-fmcg',
    'distribution-monitoring-in-fmcg' => 'pemantauan-distribusi-fmcg',
    'warehouse-and-stock-management-in-fmcg' => 'pengelolaan-gudang-stok-fmcg',
    'inventory-recording-in-mining' => 'pencatatan-inventaris-pertambangan',
    'production-planning-in-manufacturing' => 'perencanaan-produksi-manufaktur',
    'production-monitoring-in-manufacturing' => 'pemantauan-produksi-manufaktur',
    'warehouse-inventory-management-in-manufacturing' => 'manajemen-inventaris-gudang-manufaktur',
    'distribution-and-delivery-management-in-manufacturing' => 'manajemen-distribusi-pengiriman-manufaktur',
    'inventory-recording-in-manufacturing-storerooms' => 'pencatatan-inventaris-gudang-manufaktur',
];
$industrySlugReverseMap = [
    // 9 Main Industries
    'manufaktur' => 'manufacture',
    'pembiayaan' => 'multifinance',
    'distribusi' => 'distribution',
    'pertambangan' => 'mining',
    'perkebunan' => 'plantation',
    'fmcg' => 'fmcg',
    'ritel' => 'retail',
    'pendidikan' => 'education',
    'pertanian' => 'agriculture',

    // 11 Specific Sub-cases
    'kunjungan-pelanggan-sales-pembiayaan' => 'customer-visits-for-multifinance-sales',
    'audit-internal-pembiayaan' => 'internal-audits-in-multifinance',
    'promosi-digital-fmcg' => 'digital-promotions-in-fmcg',
    'pemantauan-distribusi-fmcg' => 'distribution-monitoring-in-fmcg',
    'pengelolaan-gudang-stok-fmcg' => 'warehouse-and-stock-management-in-fmcg',
    'pencatatan-inventaris-pertambangan' => 'inventory-recording-in-mining',
    'perencanaan-produksi-manufaktur' => 'production-planning-in-manufacturing',
    'pemantauan-produksi-manufaktur' => 'production-monitoring-in-manufacturing',
    'manajemen-inventaris-gudang-manufaktur' => 'warehouse-inventory-management-in-manufacturing',
    'manajemen-distribusi-pengiriman-manufaktur' => 'distribution-and-delivery-management-in-manufacturing',
    'pencatatan-inventaris-gudang-manufaktur' => 'inventory-recording-in-manufacturing-storerooms',
];

// Used Case Index & Subpages (e.g. /used-case, /used-case/manufacture, /used-case/id, /used-case/manufacture/id)
Route::get('/used-case', function () {
    return (new \App\Http\Controllers\PageController())->show(null, 'used-case');
})->name('used-case.index');

Route::get('/studi-kasus', function () {
    return redirect()->to(url('/id/studi-kasus'), 301);
});

Route::get('/studi-kasus/{case}', function (string $case) {
    return redirect()->to(url('/id/studi-kasus/' . $case), 301);
});

Route::get('/used-case/{case}', function (string $case) use ($industrySlugReverseMap) {
    if (in_array($case, available_locales(), true)) {
        app()->setLocale($case);
        if ($case === 'id') {
            return redirect()->to(url('/id/studi-kasus'), 301);
        }
        $page = \App\Models\Page::where('slug', 'used-case')->first();
        if ($page) {
            return (new \App\Http\Controllers\PageController())->show(null, 'used-case');
        }
    }

    $cleanCase = preg_replace('/\.html$/', '', $case);
    if ($cleanCase === 'financial-services') {
        return redirect()->to(url('/used-case/multifinance'), 301);
    }
    $actualCase = $industrySlugReverseMap[$cleanCase] ?? $cleanCase;
    $cptEntry = \App\Models\CptEntry::where('slug', $actualCase)->where('status', 'published')->first();
    $view = "default::pages.used-case.{$actualCase}";
    if (view()->exists($view)) {
        return view($view, ['entry' => $cptEntry]);
    }
    if ($cptEntry) {
        return view('default::pages.used-case-single', ['entry' => $cptEntry]);
    }
    abort(404);
})->name('used-case.show');

Route::get('/used-case/{case}/{locale}', function (string $case, string $locale) use ($industrySlugMap) {
    if (in_array($locale, available_locales(), true)) {
        app()->setLocale($locale);
    }
    $cleanCase = preg_replace('/\.html$/', '', $case);
    if ($locale === 'id') {
        $targetCase = $industrySlugMap[$cleanCase] ?? $cleanCase;
        return redirect()->to(url("/id/studi-kasus/{$targetCase}"), 301);
    }
    if ($cleanCase === 'financial-services') {
        return redirect()->to(url("/used-case/multifinance/{$locale}"), 301);
    }
    $cptEntry = \App\Models\CptEntry::where('slug', $cleanCase)->where('status', 'published')->first();
    $view = "default::pages.used-case.{$cleanCase}";
    if (view()->exists($view)) {
        return view($view, ['entry' => $cptEntry]);
    }
    if ($cptEntry) {
        return view('default::pages.used-case-single', ['entry' => $cptEntry]);
    }
    abort(404);
})->name('used-case.suffix.show');

if (! empty($nonDefaultLocales)) {
    // 301 Redirect old /{locale}/used-case to localized /{locale}/studi-kasus
    Route::get('/{locale}/used-case', function (string $locale) {
        if ($locale === 'id') {
            return redirect()->to(url('/id/studi-kasus'), 301);
        }
        return (new \App\Http\Controllers\PageController())->show($locale, 'used-case');
    })->where('locale', $localePattern);

    // 301 Redirect old /{locale}/used-case/{case} to localized URL (e.g. /id/used-case/multifinance -> /id/studi-kasus/pembiayaan)
    Route::get('/{locale}/used-case/{case}', function (string $locale, string $case) use ($industrySlugMap) {
        $cleanCase = preg_replace('/\.html$/', '', $case);
        if ($locale === 'id') {
            $translatedCase = $industrySlugMap[$cleanCase] ?? $cleanCase;
            return redirect()->to(url("/id/studi-kasus/{$translatedCase}"), 301);
        }
        if ($cleanCase === 'financial-services') {
            return redirect()->to(url("/{$locale}/used-case/multifinance"), 301);
        }
        $cptEntry = \App\Models\CptEntry::where('slug', $cleanCase)->where('status', 'published')->first();
        $view = "default::pages.used-case.{$cleanCase}";
        if (view()->exists($view)) {
            return view($view, ['entry' => $cptEntry]);
        }
        if ($cptEntry) {
            return view('default::pages.used-case-single', ['entry' => $cptEntry]);
        }
        abort(404);
    })->where('locale', $localePattern)->name('locale.used-case.show');

    // Localized studi-kasus routes (e.g. /id/studi-kasus/pembiayaan)
    Route::get('/{locale}/studi-kasus/{case}', function (string $locale, string $case) use ($industrySlugMap, $industrySlugReverseMap) {
        app()->setLocale($locale);
        $cleanCase = preg_replace('/\.html$/', '', $case);

        // Canonical redirect if accessed via English slug under ID (e.g. /id/studi-kasus/multifinance -> /id/studi-kasus/pembiayaan)
        if ($locale === 'id' && isset($industrySlugMap[$cleanCase])) {
            return redirect()->to(url("/id/studi-kasus/{$industrySlugMap[$cleanCase]}"), 301);
        }

        $actualCase = $industrySlugReverseMap[$cleanCase] ?? $cleanCase;
        $cptEntry = \App\Models\CptEntry::where('slug', $actualCase)->where('status', 'published')->first();
        $view = "default::pages.used-case.{$actualCase}";
        if (view()->exists($view)) {
            return view($view, ['entry' => $cptEntry]);
        }
        if ($cptEntry) {
            return view('default::pages.used-case-single', ['entry' => $cptEntry]);
        }
        abort(404);
    })->where('locale', $localePattern)->name('locale.studi-kasus.show');
}

// Legacy static articles route -> redirect to dynamic insights
Route::get('/articles/{slug}', function (string $slug) {
    $cleanSlug = preg_replace('/\.html$/', '', $slug);
    return redirect()->to(url('/insights/' . $cleanSlug), 301);
})->name('articles.legacy');

// Quick login redirect
Route::get('/login', function () use ($adminPath) {
    return redirect()->to(url("/{$adminPath}/login"));
});

// Public SEO & GEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap_index.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/main-sitemap.xsl', SitemapStyleController::class)->name('sitemap.style');
Route::get('/{type}-sitemap.xml', [SitemapController::class, 'showType'])
    ->where('type', '[a-zA-Z0-9_\\-]+')
    ->name('sitemap.type');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/feed', [FeedController::class, 'index'])->name('feed');
Route::get('/rss.xml', [FeedController::class, 'index']);
Route::get('/llms.txt', [LlmsTxtController::class, 'index'])->name('llms-txt');
Route::get('/schema-manifest.json', SchemaManifestController::class)->name('schema-manifest');
Route::get('/schema.json', [SchemaAggregatorController::class, 'index'])->name('schema-json');
Route::get('/schema/{type}', [SchemaAggregatorController::class, 'showCollection'])->name('schema-collection');
Route::get('/indexnow-{key}.txt', [IndexNowController::class, 'showKey'])->name('indexnow.key');

// Public Form Submission
Route::prefix('forms')->name('forms.')->group(function () {
    // WhatsApp OTP endpoints
    Route::post('/otp/send', [OtpController::class, 'send'])
        ->name('otp.send')
        ->middleware('throttle:10,1');
    Route::post('/otp/verify', [OtpController::class, 'verify'])
        ->name('otp.verify')
        ->middleware('throttle:20,1');
    Route::post('/otp/reset', [OtpController::class, 'reset'])
        ->name('otp.reset')
        ->middleware('throttle:20,1');

    Route::get('/{slug}', [FormSubmissionController::class, 'show'])->name('show');
    Route::post('/{slug}/submit', [FormSubmissionController::class, 'submit'])
        ->name('submit')
        ->middleware('throttle:30,1');
    Route::post('/{slug}/ajax', [FormSubmissionController::class, 'submitAjax'])
        ->name('submit.ajax')
        ->middleware('throttle:30,1');
    Route::get('/{slug}/success', [FormSubmissionController::class, 'success'])->name('success');
});

// Admin base path redirect
Route::get("/{$adminPath}", [AdminController::class, 'index'])->name('admin.index');

// Authentication Routes (under admin path)
Route::prefix($adminPath)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);

        Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])
            ->name('password.request');
        Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])
            ->name('password.email');
        Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])
            ->name('password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
            ->name('password.update');

        Route::get('/two-factor', [TwoFactorController::class, 'showChallenge'])
            ->name('two-factor.challenge');
        Route::post('/two-factor', [TwoFactorController::class, 'verify'])
            ->name('two-factor.verify');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// Admin Routes
Route::prefix($adminPath)->name('admin.')->middleware(['auth', 'enforce-2fa'])->group(function () {
    // Preview routes
    Route::get('/pages/{id}/preview', [PageController::class, 'preview'])->name('pages.preview');
    Route::get('/cpt-entries/{id}/preview', [ArchiveController::class, 'previewById'])->name('cpt-entries.preview');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:dashboard.view');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // Users Management
    Route::middleware('permission:users.view')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Roles Management
    // Route::middleware('permission:roles.view')->group(function () {
    //     Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
    //     Route::get('roles/{role}/permissions', [\App\Http\Controllers\Admin\RoleController::class, 'editPermissions'])
    //         ->name('roles.permissions.edit')
    //         ->middleware('permission:roles.assign-permissions');
    //     Route::put('roles/{role}/permissions', [\App\Http\Controllers\Admin\RoleController::class, 'updatePermissions'])
    //         ->name('roles.permissions.update')
    //         ->middleware('permission:roles.assign-permissions');
    // });

    // Role & Permission Merged View
    Route::middleware('permission:roles.view')->group(function () {
        Route::get('role-permission', [RolePermissionController::class, 'index'])
            ->name('role-permission.index');
        Route::post('role-permission/role', [RolePermissionController::class, 'storeRole'])
            ->name('role-permission.store-role')
            ->middleware('permission:roles.create');
        Route::put('role-permission/role/{role}', [RolePermissionController::class, 'updateRole'])
            ->name('role-permission.update-role')
            ->middleware('permission:roles.edit');
        Route::delete('role-permission/role/{role}', [RolePermissionController::class, 'deleteRole'])
            ->name('role-permission.delete-role')
            ->middleware('permission:roles.delete');
        Route::post('role-permission/clone/{role}', [RolePermissionController::class, 'cloneRole'])
            ->name('role-permission.clone-role')
            ->middleware('permission:roles.create');
        Route::post('role-permission/toggle/{role}', [RolePermissionController::class, 'togglePermission'])
            ->name('role-permission.toggle-permission')
            ->middleware('permission:roles.assign-permissions');
    });

    // Permissions Management
    // Route::middleware('permission:permissions.view')->group(function () {
    //     Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
    // });

    // Menus Management
    Route::middleware('permission:menus.view')->group(function () {
        Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    });

    // Media Management
    Route::middleware('permission:media.view')->group(function () {
        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::get('media/create', [MediaController::class, 'create'])
            ->name('media.create')
            ->middleware('permission:media.upload');
        Route::post('media/upload', [MediaController::class, 'upload'])
            ->name('media.upload')
            ->middleware('permission:media.upload');
        Route::put('media/{media}', [MediaController::class, 'update'])
            ->name('media.update')
            ->middleware('permission:media.edit');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])
            ->name('media.destroy')
            ->middleware('permission:media.delete');
        Route::post('media/bulk-delete', [MediaController::class, 'bulkDelete'])
            ->name('media.bulk-delete')
            ->middleware('permission:media.delete');
    });

    // Plugin Management
    Route::middleware('permission:plugins.view')->group(function () {
        Route::get('plugins', [PluginController::class, 'index'])->name('plugins.index');
        Route::post('plugins', [PluginController::class, 'store'])->name('plugins.store');
        Route::post('plugins/{plugin}/activate', [PluginController::class, 'activate'])->name('plugins.activate');
        Route::post('plugins/{plugin}/deactivate', [PluginController::class, 'deactivate'])->name('plugins.deactivate');
        Route::delete('plugins/{plugin}', [PluginController::class, 'destroy'])->name('plugins.destroy');
    });

    // Theme Management
    Route::prefix('appearance')->name('themes.')->middleware('permission:themes.view')->group(function () {
        Route::get('/themes', [ThemesController::class, 'index'])->name('index');
        Route::post('/themes/upload', [ThemesController::class, 'upload'])->name('upload');
        Route::post('/themes/{theme}/activate', [ThemesController::class, 'activate'])->name('activate');
        Route::delete('/themes/{theme}', [ThemesController::class, 'destroy'])->name('destroy');
    });

    // Custom Post Types Management
    Route::prefix('cpt')->name('cpt.')->middleware('permission:cpt.view')->group(function () {
        Route::get('/', function () {
            return view('admin.cpt.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.cpt.create');
        })->name('create');
        Route::get('/{id}/edit', function ($id) {
            return view('admin.cpt.edit', ['id' => $id]);
        })->name('edit');

        // WordPress CPT Migration
        Route::get('/migration/wordpress', function () {
            return view('admin.cpt.wordpress-migration');
        })->name('wordpress-migration');

        // CPT Entries (Content) Management
        Route::prefix('entries/{postTypeSlug}')->name('entries.')->group(function () {
            Route::get('/', function ($postTypeSlug) {
                $postType = CustomPostType::where('slug', $postTypeSlug)->firstOrFail();

                return view('admin.cpt.entries.index', ['postType' => $postType]);
            })->name('index');
            Route::get('/create', function ($postTypeSlug) {
                $postType = CustomPostType::where('slug', $postTypeSlug)->firstOrFail();

                return view('admin.cpt.entries.create', ['postType' => $postType]);
            })->name('create');
            Route::get('/reorder', function ($postTypeSlug) {
                $postType = CustomPostType::where('slug', $postTypeSlug)->firstOrFail();

                return view('admin.cpt.entries.reorder', ['postType' => $postType]);
            })->name('reorder');
            Route::get('/{id}/edit', function ($postTypeSlug, $id) {
                $postType = CustomPostType::where('slug', $postTypeSlug)->firstOrFail();

                return view('admin.cpt.entries.edit', ['postType' => $postType, 'id' => $id]);
            })->name('edit');
        });
    });

    // Pages Management
    Route::prefix('pages')->name('pages.')->middleware('permission:pages.view')->group(function () {
        Route::get('/', function () {
            return view('admin.pages.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.pages.create');
        })->name('create')->middleware('permission:pages.create');
        Route::get('/{id}/edit', function ($id) {
            return view('admin.pages.edit', ['id' => $id]);
        })->name('edit')->middleware('permission:pages.edit');
        Route::get('/{id}/preview', [PageController::class, 'preview'])
            ->name('preview')->middleware('permission:pages.edit');
    });

    // Forms Management
    Route::prefix('forms')->name('forms.')->middleware('permission:forms.view')->group(function () {
        Route::get('/', [FormController::class, 'index'])->name('index');
        Route::get('/create', [FormController::class, 'create'])
            ->name('create')
            ->middleware('permission:forms.create');
        Route::post('/', [FormController::class, 'store'])
            ->name('store')
            ->middleware('permission:forms.create');
        Route::get('/assignments', [FormController::class, 'assignments'])->name('assignments');
        Route::post('/assignments', [FormController::class, 'saveAssignments'])->name('assignments.save');
        Route::get('/{form}', [FormController::class, 'show'])->name('show');
        Route::get('/{form}/edit', [FormController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:forms.edit');
        Route::put('/{form}', [FormController::class, 'update'])
            ->name('update')
            ->middleware('permission:forms.edit');
        Route::delete('/{form}', [FormController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:forms.delete');
        Route::get('/{form}/studio/{tab?}', [FormController::class, 'studio'])
            ->name('studio')
            ->middleware('permission:forms.edit');
        Route::post('/{form}/studio', [FormController::class, 'saveStudio'])
            ->name('studio.save')
            ->middleware('permission:forms.edit');
        Route::post('/{form}/test-email', [FormController::class, 'sendTestEmail'])
            ->name('test-email')
            ->middleware('permission:forms.edit');
        Route::get('/{form}/notifications', [FormController::class, 'notifications'])
            ->name('notifications')
            ->middleware('permission:forms.edit');
        Route::post('/{form}/notifications', [FormController::class, 'updateNotifications'])
            ->name('notifications.update')
            ->middleware('permission:forms.edit');
        Route::get('/{form}/entries', [FormController::class, 'entries'])
            ->name('entries');
        Route::get('/{form}/export', [FormController::class, 'exportEntries'])
            ->name('export');
        Route::post('/{form}/toggle', [FormController::class, 'toggleStatus'])
            ->name('toggle')
            ->middleware('permission:forms.edit');
        Route::delete('/entries/{entry}', [FormController::class, 'deleteEntry'])
            ->name('entries.delete')
            ->middleware('permission:forms.delete');
    });

    // Audit log
    Route::middleware('permission:activity.view')->group(function () {
        Route::get('/activity', function () {
            return view('admin.activity.index');
        })->name('activity.index');
    });

    // Trash
    Route::middleware('permission:content.trash.view')->group(function () {
        Route::get('/trash', function () {
            return view('admin.trash.index');
        })->name('trash.index');
    });

    // Email Templates
    Route::middleware('permission:email-templates.view')->group(function () {
        Route::get('/email-templates', function () {
            return view('admin.email-templates.index');
        })->name('email-templates.index');
        Route::get('/email-templates/{id}/edit', function ($id) {
            return view('admin.email-templates.edit', ['id' => (int) $id]);
        })->name('email-templates.edit')->middleware('permission:email-templates.edit');
    });

    // Queue Dashboard
    Route::middleware('permission:queue.view')->group(function () {
        Route::get('/queue', function () {
            return view('admin.queue.index');
        })->name('queue.index');
    });

    // API Tokens
    Route::middleware('permission:api-tokens.view')->group(function () {
        Route::get('/api-tokens', function () {
            return view('admin.api-tokens.index');
        })->name('api-tokens.index');
    });

    // AI & MCP Integration Settings
    Route::middleware('permission:settings.view')->group(function () {
        Route::get('/ai-settings', function () {
            return view('admin.ai.mcp-settings');
        })->name('ai-settings.index');
    });

    // Webhooks
    Route::middleware('permission:webhooks.view')->group(function () {
        Route::get('/webhooks', function () {
            return view('admin.webhooks.index');
        })->name('webhooks.index');
    });

    // Site Health & Diagnostics
    Route::get('/system-health', [SiteHealthController::class, 'index'])
        ->name('site-health.index')
        ->middleware('permission:settings.view');

    // Database Backup Manager
    Route::get('/tools/backups', BackupManager::class)
        ->name('tools.backups')
        ->middleware('permission:settings.view');

    // Dedicated SEO Management Suite (Yoast-style)
    Route::prefix('seo')->name('seo.')->middleware('permission:settings.view')->group(function () {
        Route::get('/', SeoOverview::class)->name('index');
        Route::get('/settings', SeoGeneralSettings::class)->name('settings');
        Route::get('/indexnow', SeoIndexNow::class)->name('indexnow');
        Route::get('/redirects', RedirectTable::class)->name('redirects');
        Route::get('/bulk-editor', SeoBulkEditor::class)->name('bulk-editor');
        Route::get('/tools', fn () => redirect()->route('admin.seo.bulk-editor'))->name('tools');
    });

    // Settings (generic, group-based)
    Route::prefix('settings')->name('settings.')->middleware('permission:settings.view')->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.settings.show', 'general');
        })->name('index');
        Route::get('/{group}', function (string $group) {
            if ($group === 'seo') {
                return redirect()->route('admin.seo.settings');
            }
            if ($group === 'redirect') {
                return redirect()->route('admin.seo.redirects');
            }
            if ($group === 'api-tokens' || $group === 'tokens') {
                return redirect()->route('admin.api-tokens.index');
            }
            if ($group === 'ai' || $group === 'mcp') {
                return redirect()->route('admin.ai-settings.index');
            }
            if ($group === 'webhooks') {
                return redirect()->route('admin.webhooks.index');
            }

            abort_unless(app(SettingsRegistry::class)->hasGroup($group), 404);

            return view('admin.settings.show', ['group' => $group]);
        })->name('show');
    });

    // Custom Taxonomies Management
    Route::prefix('taxonomies')->name('taxonomies.')->middleware('permission:taxonomies.view')->group(function () {
        Route::get('/', function () {
            return view('admin.taxonomies.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.taxonomies.create');
        })->name('create');
        Route::get('/{id}/edit', function ($id) {
            return view('admin.taxonomies.edit', ['id' => $id]);
        })->name('edit');

        // Taxonomy Terms Management
        Route::prefix('{taxonomy}/terms')->name('terms.')->group(function () {
            Route::get('/', function ($taxonomyId) {
                $taxonomy = CustomTaxonomy::findOrFail($taxonomyId);

                return view('admin.taxonomies.terms.index', ['taxonomy' => $taxonomy]);
            })->name('index');

        });
    });
});

// Frontend Page Route is now handled in PluginServiceProvider to ensure it runs after plugin routes
// Route::get('/{slug}', [\App\Http\Controllers\PageController::class, 'show'])
//     ->where('slug', '(?!' . preg_quote(config('admin.path', 'admin'), '/') . ')[a-zA-Z0-9\-]+')
//     ->name('pages.show');
