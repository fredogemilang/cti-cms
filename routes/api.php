<?php

use App\Http\Controllers\Api\TranslationApiController;
use App\Http\Controllers\Api\V1\Admin\ActivityLogAdminController;
use App\Http\Controllers\Api\V1\Admin\AppearanceAdminController;
use App\Http\Controllers\Api\V1\Admin\CptAdminController;
use App\Http\Controllers\Api\V1\Admin\CptEntryAdminController;
use App\Http\Controllers\Api\V1\Admin\EmailTemplateAdminController;
use App\Http\Controllers\Api\V1\Admin\FormAdminController;
use App\Http\Controllers\Api\V1\Admin\IndexingLogAdminController;
use App\Http\Controllers\Api\V1\Admin\MediaAdminController;
use App\Http\Controllers\Api\V1\Admin\MenuAdminController;
use App\Http\Controllers\Api\V1\Admin\PageAdminController;
use App\Http\Controllers\Api\V1\Admin\PageRevisionAdminController;
use App\Http\Controllers\Api\V1\Admin\PluginAdminController;
use App\Http\Controllers\Api\V1\Admin\RedirectAdminController;
use App\Http\Controllers\Api\V1\Admin\SeoAdminController;
use App\Http\Controllers\Api\V1\Admin\SettingsAdminController;
use App\Http\Controllers\Api\V1\Admin\TaxonomyAdminController;
use App\Http\Controllers\Api\V1\Admin\UserAdminController;
use App\Http\Controllers\Api\V1\Admin\WebhookAdminController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ContentFeedController;
use App\Http\Controllers\Api\V1\CptController;
use App\Http\Controllers\Api\V1\FormController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\MenuPublicController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\SettingsPublicController;
use App\Http\Controllers\Api\V1\TaxonomyPublicController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.cors')->prefix('v1')->group(function () {
    // Auth
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware(['api.auth', 'throttle:60,1']);
    Route::get('/me', [AuthController::class, 'me'])->middleware(['api.auth', 'throttle:60,1']);

    // Content Feed — LLM-friendly flat JSON for AI chatbot consumption (auth required)
    Route::get('/content-feed/{locale?}', ContentFeedController::class)
        ->middleware(['api.auth', 'throttle:60,1'])
        ->name('api.content-feed');

    // Public content (read-only, rate-limited)
    Route::middleware('throttle:60,1')->group(function () {
        // String Translations Public API Dictionary
        Route::get('/translations/{locale}', [TranslationApiController::class, 'index']);

        Route::get('/pages', [PageController::class, 'index']);
        Route::get('/pages/{slug}', [PageController::class, 'show']);
        Route::get('/cpt/{type}', [CptController::class, 'index']);
        Route::get('/cpt/{type}/{slug}', [CptController::class, 'show']);
        Route::get('/menus', [MenuPublicController::class, 'index']);
        Route::get('/taxonomies', [TaxonomyPublicController::class, 'index']);
        Route::get('/taxonomies/{slug}/terms', [TaxonomyPublicController::class, 'listTerms']);
        Route::get('/settings/public', [SettingsPublicController::class, 'index']);
        Route::get('/redirects', [RedirectAdminController::class, 'publicList']);

        // Media — public read, authenticated write only
        Route::get('/media', [MediaController::class, 'index']);
        Route::get('/media/{id}', [MediaController::class, 'show']);

        // OpenAPI spec stub (restricted to authenticated API clients)
        Route::get('/openapi.json', function () {
            return response()->json([
                'openapi' => '3.1.0',
                'info' => [
                    'title' => setting('site_name', config('app.name')).' API',
                    'version' => '1.0.0',
                    'description' => 'Public content + authenticated mutation surface.',
                ],
                'servers' => [['url' => url('/api/v1')]],
                'paths' => [
                    '/pages' => ['get' => ['summary' => 'List published pages']],
                    '/pages/{slug}' => ['get' => ['summary' => 'Get a single page']],
                    '/cpt/{type}' => ['get' => ['summary' => 'List CPT entries']],
                    '/cpt/{type}/{slug}' => ['get' => ['summary' => 'Get a CPT entry']],
                    '/media' => ['get' => ['summary' => 'List media']],
                    '/forms/{slug}/submit' => ['post' => ['summary' => 'Submit a form']],
                    '/auth/login' => ['post' => ['summary' => 'Exchange credentials for a token']],
                    '/auth/logout' => ['post' => ['summary' => 'Revoke current token']],
                    '/me' => ['get' => ['summary' => 'Get current authenticated user']],
                ],
            ]);
        })->middleware('api.auth');
    });

    // Form submission (public, with throttle)
    Route::post('/forms/{slug}/submit', [FormController::class, 'submit'])
        ->middleware('throttle:30,1');

    // Admin Headless Management CRUD API
    Route::prefix('admin')->middleware(['api.auth:admin', 'throttle:60,1'])->group(function () {
        // CPT Schema Management
        Route::get('/cpt', [CptAdminController::class, 'index'])->middleware('permission:cpt.view');
        Route::post('/cpt', [CptAdminController::class, 'store'])->middleware('permission:cpt.create');
        Route::get('/cpt/{id}', [CptAdminController::class, 'show'])->middleware('permission:cpt.view');
        Route::put('/cpt/{id}', [CptAdminController::class, 'update'])->middleware('permission:cpt.edit');
        Route::delete('/cpt/{id}', [CptAdminController::class, 'destroy'])->middleware('permission:cpt.delete');
        Route::get('/cpt/{id}/fields', [CptAdminController::class, 'listFields'])->middleware('permission:cpt.view');
        Route::post('/cpt/{id}/fields', [CptAdminController::class, 'storeField'])->middleware('permission:cpt.edit,cpt.create');
        Route::put('/cpt/{id}/fields/{fieldId}', [CptAdminController::class, 'updateField'])->middleware('permission:cpt.edit');
        Route::delete('/cpt/{id}/fields/{fieldId}', [CptAdminController::class, 'destroyField'])->middleware('permission:cpt.edit,cpt.delete');

        // CPT Entries & Relationships CRUD
        Route::get('/cpt/{type}/entries', [CptEntryAdminController::class, 'index'])->middleware('permission:cpt.view,cpt.entries.view');
        Route::post('/cpt/{type}/entries', [CptEntryAdminController::class, 'store'])->middleware('permission:cpt.create,cpt.entries.create');
        Route::get('/cpt/{type}/entries/{id}', [CptEntryAdminController::class, 'show'])->middleware('permission:cpt.view,cpt.entries.view');
        Route::put('/cpt/{type}/entries/{id}', [CptEntryAdminController::class, 'update'])->middleware('permission:cpt.edit,cpt.entries.edit');
        Route::delete('/cpt/{type}/entries/{id}', [CptEntryAdminController::class, 'destroy'])->middleware('permission:cpt.delete,cpt.entries.delete');

        // Pages & Page Blocks CRUD
        Route::get('/pages', [PageAdminController::class, 'index'])->middleware('permission:pages.view');
        Route::post('/pages', [PageAdminController::class, 'store'])->middleware('permission:pages.create');
        Route::get('/pages/{id}', [PageAdminController::class, 'show'])->middleware('permission:pages.view');
        Route::put('/pages/{id}', [PageAdminController::class, 'update'])->middleware('permission:pages.edit');
        Route::delete('/pages/{id}', [PageAdminController::class, 'destroy'])->middleware('permission:pages.delete');
        Route::get('/pages/{id}/blocks', [PageAdminController::class, 'listBlocks'])->middleware('permission:pages.view');
        Route::post('/pages/{id}/blocks', [PageAdminController::class, 'storeBlock'])->middleware('permission:pages.edit');
        Route::put('/pages/{id}/blocks/{blockId}', [PageAdminController::class, 'updateBlock'])->middleware('permission:pages.edit');
        Route::delete('/pages/{id}/blocks/{blockId}', [PageAdminController::class, 'destroyBlock'])->middleware('permission:pages.edit');
        Route::get('/pages/{id}/seo', [SeoAdminController::class, 'getPageSeo'])->middleware('permission:pages.view,seo.view');
        Route::put('/pages/{id}/seo', [SeoAdminController::class, 'updatePageSeo'])->middleware('permission:pages.edit,seo.edit');

        // CPT Entries SEO
        Route::get('/cpt/{type}/entries/{id}/seo', [SeoAdminController::class, 'getCptEntrySeo'])->middleware('permission:cpt.view,cpt.entries.view,seo.view');
        Route::put('/cpt/{type}/entries/{id}/seo', [SeoAdminController::class, 'updateCptEntrySeo'])->middleware('permission:cpt.edit,cpt.entries.edit,seo.edit');

        // Media Management API
        Route::post('/media/upload', [MediaAdminController::class, 'upload'])->middleware('permission:media.upload');
        Route::put('/media/{id}', [MediaAdminController::class, 'update'])->middleware('permission:media.edit');
        Route::delete('/media/{id}', [MediaAdminController::class, 'destroy'])->middleware('permission:media.delete');
        Route::post('/media/bulk-delete', [MediaAdminController::class, 'bulkDelete'])->middleware('permission:media.delete');

        // Menus Management API
        Route::get('/menus', [MenuAdminController::class, 'index'])->middleware('permission:menus.view');
        Route::post('/menus', [MenuAdminController::class, 'store'])->middleware('permission:menus.create');
        Route::get('/menus/{id}', [MenuAdminController::class, 'show'])->middleware('permission:menus.view');
        Route::put('/menus/{id}', [MenuAdminController::class, 'update'])->middleware('permission:menus.edit');
        Route::delete('/menus/{id}', [MenuAdminController::class, 'destroy'])->middleware('permission:menus.delete');
        Route::post('/menus/reorder', [MenuAdminController::class, 'reorder'])->middleware('permission:menus.edit');

        // Form Builder & Entries List API
        Route::get('/forms', [FormAdminController::class, 'index'])->middleware('permission:forms.view');
        Route::post('/forms', [FormAdminController::class, 'store'])->middleware('permission:forms.create');
        Route::get('/forms/{id}', [FormAdminController::class, 'show'])->middleware('permission:forms.view');
        Route::put('/forms/{id}', [FormAdminController::class, 'update'])->middleware('permission:forms.edit');
        Route::delete('/forms/{id}', [FormAdminController::class, 'destroy'])->middleware('permission:forms.delete');
        Route::get('/forms/{id}/entries', [FormAdminController::class, 'listEntries'])->middleware('permission:forms.view');
        Route::delete('/forms/{id}/entries/{entryId}', [FormAdminController::class, 'destroyEntry'])->middleware('permission:forms.delete');

        // Taxonomies & Terms API
        Route::get('/taxonomies', [TaxonomyAdminController::class, 'index'])->middleware('permission:taxonomies.view');
        Route::post('/taxonomies', [TaxonomyAdminController::class, 'store'])->middleware('permission:taxonomies.create');
        Route::put('/taxonomies/{id}', [TaxonomyAdminController::class, 'update'])->middleware('permission:taxonomies.edit');
        Route::delete('/taxonomies/{id}', [TaxonomyAdminController::class, 'destroy'])->middleware('permission:taxonomies.delete');
        Route::get('/taxonomies/{id}/terms', [TaxonomyAdminController::class, 'listTerms'])->middleware('permission:taxonomies.view');
        Route::post('/taxonomies/{id}/terms', [TaxonomyAdminController::class, 'storeTerm'])->middleware('permission:taxonomies.create,taxonomies.edit');
        Route::put('/taxonomies/{id}/terms/{termId}', [TaxonomyAdminController::class, 'updateTerm'])->middleware('permission:taxonomies.edit');
        Route::delete('/taxonomies/{id}/terms/{termId}', [TaxonomyAdminController::class, 'destroyTerm'])->middleware('permission:taxonomies.delete');

        // Settings API
        Route::get('/settings', [SettingsAdminController::class, 'index'])->middleware('permission:settings.view');
        Route::get('/settings/{group}', [SettingsAdminController::class, 'show'])->middleware('permission:settings.view');
        Route::put('/settings/{group}', [SettingsAdminController::class, 'update'])->middleware('permission:settings.edit');

        // Redirect Rules API
        Route::get('/redirects', [RedirectAdminController::class, 'index'])->middleware('permission:settings.view,seo.view');
        Route::post('/redirects', [RedirectAdminController::class, 'store'])->middleware('permission:seo.edit,settings.edit');
        Route::put('/redirects/{id}', [RedirectAdminController::class, 'update'])->middleware('permission:seo.edit,settings.edit');
        Route::delete('/redirects/{id}', [RedirectAdminController::class, 'destroy'])->middleware('permission:seo.edit,settings.edit');

        // Webhooks Engine API
        Route::get('/webhooks', [WebhookAdminController::class, 'index'])->middleware('permission:webhooks.view');
        Route::post('/webhooks', [WebhookAdminController::class, 'store'])->middleware('permission:webhooks.create');
        Route::put('/webhooks/{id}', [WebhookAdminController::class, 'update'])->middleware('permission:webhooks.edit');
        Route::delete('/webhooks/{id}', [WebhookAdminController::class, 'destroy'])->middleware('permission:webhooks.delete');
        Route::get('/webhooks/{id}/deliveries', [WebhookAdminController::class, 'deliveries'])->middleware('permission:webhooks.view');

        // User & Role Management API
        Route::get('/users', [UserAdminController::class, 'index'])->middleware('permission:users.view');
        Route::post('/users', [UserAdminController::class, 'store'])->middleware('permission:users.create');
        Route::get('/users/{id}', [UserAdminController::class, 'show'])->middleware('permission:users.view');
        Route::put('/users/{id}', [UserAdminController::class, 'update'])->middleware('permission:users.edit');
        Route::delete('/users/{id}', [UserAdminController::class, 'destroy'])->middleware('permission:users.delete');
        Route::get('/roles', [UserAdminController::class, 'listRoles'])->middleware('permission:users.view,roles.view');

        // Activity Logs API
        Route::get('/activity-logs', [ActivityLogAdminController::class, 'index'])->middleware('permission:activity.view');

        // Plugin Management API
        Route::get('/plugins', [PluginAdminController::class, 'index'])->middleware('permission:plugins.view');
        Route::post('/plugins/{slug}/toggle', [PluginAdminController::class, 'toggle'])->middleware('permission:plugins.activate,plugins.deactivate');

        // Page Revisions API
        Route::get('/pages/{id}/revisions', [PageRevisionAdminController::class, 'index'])->middleware('permission:pages.view,pages.edit');
        Route::post('/pages/{id}/revisions/{revisionId}/restore', [PageRevisionAdminController::class, 'restore'])->middleware('permission:pages.edit');

        // Email Templates API
        Route::get('/email-templates', [EmailTemplateAdminController::class, 'index'])->middleware('permission:email-templates.view');
        Route::get('/email-templates/{id}', [EmailTemplateAdminController::class, 'show'])->middleware('permission:email-templates.view');
        Route::put('/email-templates/{id}', [EmailTemplateAdminController::class, 'update'])->middleware('permission:email-templates.edit');

        // IndexNow & Sitemap Indexing Logs API
        Route::get('/seo/indexing-logs', [IndexingLogAdminController::class, 'index'])->middleware('permission:settings.view,seo.view');

        // Appearance & Themes API
        Route::get('/themes', [AppearanceAdminController::class, 'index'])->middleware('permission:themes.view');
        Route::post('/themes/upload', [AppearanceAdminController::class, 'upload'])->middleware('permission:themes.manage');
        Route::post('/themes/{slug}/activate', [AppearanceAdminController::class, 'activate'])->middleware('permission:themes.manage');
    });
});
