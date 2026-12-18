<?php

namespace Plugins\PartnerStories\Providers;

use App\Events\RenderAdminMenu;
use App\Providers\CmsPluginServiceProvider;
use Illuminate\Support\Facades\View;
use Plugins\PartnerStories\Livewire\PartnerStoriesManager;

class PartnerStoriesServiceProvider extends CmsPluginServiceProvider
{
    protected string $pluginSlug = 'partner-stories';

    protected array $livewireComponents = [
        'partner-stories.manager' => PartnerStoriesManager::class,
    ];

    public function boot(): void
    {
        parent::boot();

        View::addNamespace('partner-stories', dirname(__DIR__, 2).'/resources/views');
    }

    protected function registerMenuItems(RenderAdminMenu $event): void
    {
        $event->addMenuItem([
            'title' => 'Partner Stories',
            'route' => 'admin.partner-stories.index',
            'activeRoutePattern' => 'admin.partner-stories.*',
            'url' => route('admin.partner-stories.index'),
            'icon' => 'smart_display',
            'permission' => 'partner-stories.view',
            'is_active' => true,
            'source' => 'plugin:partner-stories',
            'section' => 'CONTENT',
            'children' => [],
        ]);
    }
}
