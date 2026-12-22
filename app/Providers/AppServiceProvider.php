<?php

namespace App\Providers;

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnforceTwoFactor;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ActivityLogger;
use App\Services\Ai\AiResourceRegistry;
use App\Services\BreadcrumbService;
use App\Services\ContentTypeRegistry;
use App\Services\GoogleIndexingService;
use App\Services\IndexNowService;
use App\Services\MediaUsageService;
use App\Services\PageTemplateService;
use App\Services\Schema\Providers\OrganizationSchemaProvider;
use App\Services\Schema\Providers\PageSchemaProvider;
use App\Services\Schema\SchemaRegistry;
use App\Services\SettingsRegistry;
use App\Services\TaxonomyRegistry;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

/**
 * Core application service provider.
 *
 * Registers global singletons only. Events, settings, plugins,
 * and themes each have their own dedicated service provider.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingsRegistry::class);
        $this->app->singleton(ContentTypeRegistry::class);
        $this->app->singleton(TaxonomyRegistry::class);
        $this->app->singleton(BreadcrumbService::class);
        $this->app->singleton(IndexNowService::class);
        $this->app->singleton(GoogleIndexingService::class);
        $this->app->singleton(ActivityLogger::class);
        $this->app->singleton(MediaUsageService::class);
        $this->app->singleton(PageTemplateService::class);

        // AI & Extensible Schema Registry 2.0
        $this->app->singleton(AiResourceRegistry::class);
        $this->app->singleton(SchemaRegistry::class, function ($app) {
            $registry = new SchemaRegistry;
            $registry->registerProvider($app->make(OrganizationSchemaProvider::class));
            $registry->registerProvider($app->make(PageSchemaProvider::class));

            return $registry;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (class_exists(Livewire::class)) {
            Livewire::addPersistentMiddleware([
                CheckPermission::class,
                CheckRole::class,
                EnforceTwoFactor::class,
                EnsureUserIsActive::class,
            ]);
        }

        $excludeTables = config('backup.backup.source.exclude_tables', []);
        if (! empty($excludeTables) && is_array($excludeTables)) {
            foreach ((array) config('backup.backup.source.databases', []) as $conn) {
                if (is_string($conn) && config("database.connections.{$conn}") !== null) {
                    $existing = (array) config("database.connections.{$conn}.dump.exclude_tables", []);
                    config([
                        "database.connections.{$conn}.dump.exclude_tables" => array_values(array_unique(array_merge($existing, $excludeTables))),
                    ]);
                }
            }
        }

        /** @var AiResourceRegistry $aiRegistry */
        $aiRegistry = $this->app->make(AiResourceRegistry::class);
        $aiRegistry->registerResource('Schema Manifest (AI Index)', url('/schema-manifest.json'), 'Machine-readable Data Catalog Index');
        $aiRegistry->registerResource('Schema Knowledge Graph', url('/schema.json'), 'Aggregated site-wide JSON-LD graph');

        Page::saved(function (Page $page) {
            app(IndexNowService::class)->pingEntity($page);
            app(GoogleIndexingService::class)->pingEntity($page, 'URL_UPDATED');
            app(SchemaRegistry::class)->clearCache();
        });

        Page::deleted(function (Page $page) {
            app(IndexNowService::class)->pingEntity($page);
            app(GoogleIndexingService::class)->pingEntity($page, 'URL_DELETED');
            app(SchemaRegistry::class)->clearCache();
        });

        // Flush setting memo between queued jobs
        $this->app['events']->listen(JobProcessing::class, function () {
            Setting::flushMemo();
        });
    }
}
