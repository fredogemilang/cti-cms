<?php

namespace Themes\Iccom;

use App\Http\Controllers\PartnershipController;
use App\Models\CptEntry;
use App\Models\CustomPostType;
use App\Models\Form;
use App\Models\FormEntry;
use App\Services\SettingsRegistry;
use App\Support\Action;
use App\Support\Filter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Themes\Iccom\Console\Commands\SeedIccomFormsCommand;
use Themes\Iccom\Services\MembershipFormSyncService;

/**
 * iCCom theme service provider.
 *
 * Restores iCCom-specific settings, home view data, and routes
 * (domicile manager, partnership inquiry) without modifying core files.
 */
class IccomThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MembershipFormSyncService::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                SeedIccomFormsCommand::class,
            ]);
        }

        $registry = $this->app->make(SettingsRegistry::class);

        $registry->registerGroup('domicile', [
            'label' => 'Domicile',
            'icon' => 'location_on',
            'order' => 90,
            'description' => 'Manage regional provinces and cities/regencies used for user registration.',
            'component' => 'admin.settings.domicile-manager',
        ]);

        Filter::add('home.view_data', function (array $data): array {
            return $data + [
                'testimonials' => $this->latestEntries('testimonials', 6),
                'partners' => $this->latestEntries('our-partners'),
            ];
        });

        Filter::add('form.validate_submission', function (array $errors, Form $form, array $validatedData, array $rawData): array {
            return $this->app->make(MembershipFormSyncService::class)
                ->validateSubmission($errors, $form, $validatedData, $rawData);
        });

        Filter::add('form.submission_data', function (array $validatedData, Form $form, array $rawData): array {
            return $this->app->make(MembershipFormSyncService::class)
                ->normalizeSubmissionData($validatedData, $form, $rawData);
        });

        Action::add('form.submitted', function (Form $form, FormEntry $entry, array $validatedData): void {
            $this->app->make(MembershipFormSyncService::class)
                ->syncSubmittedEntry($form, $entry, $validatedData);
        });

        Action::add('routes.before_catch_all', function (): void {
            Route::post('/partner', [PartnershipController::class, 'store'])
                ->name('partner.store')
                ->middleware('throttle:30,1');
        });
    }

    /**
     * Fetch published entries for a theme-specific CPT slug.
     *
     * @return Collection<int, CptEntry>
     */
    protected function latestEntries(string $cptSlug, ?int $limit = null): Collection
    {
        $cpt = CustomPostType::where('slug', $cptSlug)->first();
        if (! $cpt) {
            return collect();
        }

        $query = CptEntry::with(['author', 'terms'])
            ->where('post_type_id', $cpt->id)
            ->where('status', 'published')
            ->latest();

        if ($limit !== null) {
            $query->take($limit);
        }

        return $query->get();
    }
}
