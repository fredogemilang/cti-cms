<?php

namespace Tests\Feature;

use App\Models\CptEntry;
use App\Models\CustomPostType;
use App\Models\CustomTaxonomy;
use App\Models\Domicile;
use App\Models\Form;
use App\Models\FormEntry;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PartnershipInquiry;
use App\Models\Plugin;
use App\Models\Role;
use App\Models\Setting;
use App\Models\TaxonomyTerm;
use App\Models\Theme;
use App\Models\User;
use App\Services\PluginLoader;
use App\Services\SettingsRegistry;
use App\Services\ThemeLoader;
use App\Support\Action;
use App\Support\Filter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Plugins\Membership\Models\Membership;
use Tests\TestCase;

class IccomIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Action::clear();
        Filter::clear();

        parent::tearDown();
    }

    protected function activateIccomEnvironment(): void
    {
        $theme = Theme::create([
            'name' => 'iCCom',
            'slug' => 'iccom',
            'version' => '1.0.0',
            'is_active' => true,
        ]);

        app(ThemeLoader::class)->setActiveTheme($theme);

        foreach ([
            ['slug' => 'posts', 'name' => 'Posts', 'provider' => 'Plugins\\Posts\\Providers\\PostsServiceProvider'],
            ['slug' => 'events', 'name' => 'Events', 'provider' => 'Plugins\\Events\\Providers\\EventsServiceProvider'],
            ['slug' => 'membership', 'name' => 'Membership', 'provider' => 'Plugins\\Membership\\Providers\\MembershipServiceProvider'],
            ['slug' => 'article-submission', 'name' => 'Article Submission', 'provider' => 'Plugins\\ArticleSubmission\\Providers\\ArticleSubmissionServiceProvider'],
        ] as $plugin) {
            Plugin::create([
                'name' => $plugin['name'],
                'slug' => $plugin['slug'],
                'version' => '1.0.0',
                'provider' => $plugin['provider'],
                'is_active' => true,
            ]);
        }

        app(PluginLoader::class)->boot();

        Route::middleware('web')->group(function (): void {
            Action::run('routes.before_catch_all', config('admin.path', 'admin'), 'nothing-to-match');
        });
        Route::getRoutes()->refreshNameLookups();

        $this->artisan('migrate', ['--no-interaction' => true]);
    }

    public function test_iccom_theme_provider_registers_domicile_settings_and_home_view_data(): void
    {
        $user = User::factory()->create();
        Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'template' => 'home',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);

        $this->activateIccomEnvironment();

        $this->assertTrue(app(SettingsRegistry::class)->hasGroup('domicile'));
        $this->assertTrue(Route::has('partner.store'));

        $this->get('/')
            ->assertOk()
            ->assertSee('iCCom');
    }

    public function test_partnership_inquiry_submission_validates_and_persists(): void
    {
        $this->activateIccomEnvironment();

        $response = $this->from('/partner')->post(route('partner.store'), [
            'company_name' => 'PT Cloud Nusantara',
            'website' => 'https://cloudnusantara.id',
            'contact_name' => 'Budi Santoso',
            'email' => 'budi@cloudnusantara.id',
            'partnership_type' => 'corporate',
            'message' => 'Interested in sponsoring an upcoming iCCom conference.',
        ]);

        $response->assertRedirect('/partner');
        $response->assertSessionHas('partner_success');

        $this->assertDatabaseHas('partnership_inquiries', [
            'company_name' => 'PT Cloud Nusantara',
            'email' => 'budi@cloudnusantara.id',
            'partnership_type' => 'corporate',
            'status' => 'new',
        ]);

        $this->assertSame(1, PartnershipInquiry::count());
    }

    public function test_domicile_model_and_complete_expired_events_command_work(): void
    {
        Domicile::create([
            'code' => '31',
            'name' => 'DKI Jakarta',
            'type' => 'province',
            'parent_code' => null,
        ]);

        $this->assertDatabaseHas('domiciles', [
            'code' => '31',
            'name' => 'DKI Jakarta',
            'type' => 'province',
        ]);

        $this->artisan('events:complete-expired')->assertExitCode(0);
    }

    public function test_our_partners_on_homepage_are_grouped_by_taxonomy_term(): void
    {
        $user = User::factory()->create();
        Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'template' => 'home',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);

        $cpt = CustomPostType::create([
            'name' => 'our_partners',
            'singular_label' => 'Our Partner',
            'plural_label' => 'Our Partners',
            'slug' => 'our-partners',
            'is_active' => true,
        ]);

        $taxonomy = CustomTaxonomy::create([
            'name' => 'partners_category',
            'singular_label' => 'Category',
            'plural_label' => 'Categories',
            'slug' => 'partners-category',
            'post_types' => ['our-partners'],
            'is_active' => true,
        ]);

        $corpTerm = TaxonomyTerm::create([
            'taxonomy_id' => $taxonomy->id,
            'name' => 'Corporate Partner',
            'slug' => 'corporate-partner',
        ]);

        $uniTerm = TaxonomyTerm::create([
            'taxonomy_id' => $taxonomy->id,
            'name' => 'University Partner',
            'slug' => 'university-partner',
        ]);

        $commTerm = TaxonomyTerm::create([
            'taxonomy_id' => $taxonomy->id,
            'name' => 'Community Partner',
            'slug' => 'community-partner',
        ]);

        $corpPartner = CptEntry::create([
            'post_type_id' => $cpt->id,
            'title' => 'TiDB',
            'slug' => 'tidb',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);
        $corpPartner->terms()->attach($corpTerm->id);

        $uniPartner = CptEntry::create([
            'post_type_id' => $cpt->id,
            'title' => 'Binus University',
            'slug' => 'binus-university',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);
        $uniPartner->terms()->attach($uniTerm->id);

        $commPartner = CptEntry::create([
            'post_type_id' => $cpt->id,
            'title' => 'Cloud Native ID',
            'slug' => 'cloud-native-id',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);
        $commPartner->terms()->attach($commTerm->id);

        $this->activateIccomEnvironment();

        $response = $this->get('/');
        $response->assertOk();
        $html = $response->getContent();

        $this->assertMatchesRegularExpression("/partnerData\['corporate'\]\.push\(\{\s*name:\s*\"TiDB\"/", $html);
        $this->assertMatchesRegularExpression("/partnerData\['university'\]\.push\(\{\s*name:\s*\"Binus University\"/", $html);
        $this->assertMatchesRegularExpression("/partnerData\['community'\]\.push\(\{\s*name:\s*\"Cloud Native ID\"/", $html);
        $this->assertDoesNotMatchRegularExpression("/partnerData\['corporate'\]\.push\(\{\s*name:\s*\"Binus University\"/", $html);
    }

    public function test_iccom_seed_forms_command_is_idempotent_and_renders_forms_with_gdpr_and_page_blocks(): void
    {
        $user = User::factory()->create();

        $home = Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'template' => 'home',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);
        PageBlock::create([
            'page_id' => $home->id,
            'name' => 'membership_form_title',
            'type' => 'text',
            'value' => 'Become an iCCom Member',
        ]);

        $partner = Page::create([
            'title' => 'Partner',
            'slug' => 'partner',
            'template' => 'partner',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);
        PageBlock::create([
            'page_id' => $partner->id,
            'name' => 'form_title',
            'type' => 'text',
            'value' => 'Collaborate With Us',
        ]);

        Form::create([
            'name' => 'Talent Referral',
            'slug' => 'talent-referral',
            'is_active' => true,
            'submit_button_text' => 'Submit',
            'confirmations' => ['type' => 'message', 'message' => 'Thanks!'],
            'spam_protection' => ['honeypot' => true, 'captcha_provider' => 'none'],
        ]);

        $this->activateIccomEnvironment();

        $this->artisan('iccom:seed-forms')->assertExitCode(0);
        $this->artisan('iccom:seed-forms')->assertExitCode(0);

        $this->assertSame(1, Form::where('slug', 'join-membership')->count());
        $this->assertSame(1, Form::where('slug', 'partnership-inquiry')->count());

        $membershipForm = Form::with('fields')->where('slug', 'join-membership')->firstOrFail();
        $partnerForm = Form::with('fields')->where('slug', 'partnership-inquiry')->firstOrFail();
        $talentForm = Form::with('fields')->where('slug', 'talent-referral')->firstOrFail();

        $this->assertNotNull($membershipForm->fields->firstWhere('type', 'gdpr'));
        $this->assertNotNull($membershipForm->fields->firstWhere('type', 'domicile'));
        $this->assertNotNull($partnerForm->fields->firstWhere('type', 'gdpr'));
        $this->assertNotNull($talentForm->fields->firstWhere('type', 'gdpr'));

        $assignments = Setting::get('theme_iccom_form_assignments', []);
        $this->assertSame($membershipForm->id, $assignments['membership_form']);
        $this->assertSame($partnerForm->id, $assignments['partner_form']);
        $this->assertSame($talentForm->id, $assignments['talent_referral_form']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Become an iCCom Member')
            ->assertSee('form-join-membership')
            ->assertSee('gdpr_consent');

        $membershipHtml = view('iccom::membership.register')->render();
        $this->assertStringContainsString('Become an iCCom Member', $membershipHtml);
        $this->assertStringContainsString('form-join-membership', $membershipHtml);
        $this->assertStringContainsString('gdpr_consent', $membershipHtml);

        $this->get('/partner')
            ->assertOk()
            ->assertSee('Collaborate With Us')
            ->assertSee('form-partnership-inquiry')
            ->assertSee('gdpr_consent');

        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_super_admin' => true,
        ]);
        $user->roles()->attach($role->id);

        $this->actingAs($user)
            ->get(route('admin.forms.studio', [$membershipForm->id, 'fields']))
            ->assertOk()
            ->assertSee('Domicile Selector');

        $this->actingAs($user)
            ->get(route('admin.forms.assignments'))
            ->assertOk()
            ->assertSee('Join Membership Form')
            ->assertSee('Partnership Inquiry Form');
    }

    public function test_join_membership_form_validates_gdpr_and_syncs_entry_to_membership(): void
    {
        $this->activateIccomEnvironment();
        $this->artisan('iccom:seed-forms')->assertExitCode(0);

        // Missing GDPR consent & "Other" domicile specification must fail without creating entries or members
        $failed = $this->from('/membership')->post(route('forms.submit', 'join-membership'), [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'phone' => '123',
            'job_level' => 'Mid Level',
            'job_title' => 'Cloud Engineer',
            'domicile' => 'Other',
            'domicile_other' => '',
            'institution' => 'PT Awan Indonesia',
            'industry' => 'Technology',
            'linkedin' => 'https://notlinkedin.com/in/andi',
        ]);

        $failed->assertRedirect('/membership');
        $failed->assertSessionHasErrors(['gdpr_consent', 'domicile', 'phone', 'linkedin']);
        $this->assertSame(0, FormEntry::count());
        $this->assertSame(0, Membership::count());

        // Valid submission creates FormEntry AND User + Membership (pending) with resolved Other domicile
        $passed = $this->from('/membership')->post(route('forms.submit', 'join-membership'), [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'job_level' => 'Mid Level',
            'job_title' => 'Cloud Engineer',
            'domicile' => 'Other',
            'domicile_other' => 'Singapore',
            'institution' => 'PT Awan Indonesia',
            'industry' => 'Technology',
            'education_level' => 'S1',
            'linkedin' => 'https://linkedin.com/in/andipratama',
            'gdpr_consent' => '1',
        ]);

        $passed->assertRedirect('/membership');
        $passed->assertSessionHas('success');

        $this->assertSame(1, FormEntry::count());
        $entry = FormEntry::firstOrFail();
        $this->assertSame('Singapore', $entry->data['domicile']);
        $this->assertArrayNotHasKey('spacer_row_3', $entry->data);
        $this->assertArrayNotHasKey('spacer_row_4', $entry->data);

        $memberUser = User::where('email', 'andi@example.com')->firstOrFail();
        $membership = Membership::where('user_id', $memberUser->id)->firstOrFail();
        $this->assertSame('pending', $membership->status);
        $this->assertSame('Singapore', $membership->metadata['domicile']);
        $this->assertSame($entry->id, $membership->metadata['form_entry_id']);

        // Duplicate active member email is rejected
        $duplicate = $this->from('/membership')->post(route('forms.submit', 'join-membership'), [
            'name' => 'Andi Duplicate',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'job_level' => 'Senior Level',
            'job_title' => 'Architect',
            'domicile' => 'Jakarta',
            'institution' => 'PT Awan Indonesia',
            'industry' => 'Technology',
            'gdpr_consent' => '1',
        ]);

        $duplicate->assertRedirect('/membership');
        $duplicate->assertSessionHasErrors(['email']);
        $this->assertSame(1, FormEntry::count());
        $this->assertSame(1, Membership::count());
    }

    public function test_partnership_inquiry_form_requires_gdpr_and_saves_form_entry(): void
    {
        $this->activateIccomEnvironment();
        $this->artisan('iccom:seed-forms')->assertExitCode(0);

        $failed = $this->from('/partner')->post(route('forms.submit', 'partnership-inquiry'), [
            'company_name' => 'PT Cloud Partner',
            'website' => 'https://cloudpartner.id',
            'contact_name' => 'Siti Aminah',
            'email' => 'siti@cloudpartner.id',
            'partnership_type' => 'corporate',
            'message' => 'Sponsoring next cloud meetup.',
        ]);

        $failed->assertRedirect('/partner');
        $failed->assertSessionHasErrors(['gdpr_consent']);
        $this->assertSame(0, FormEntry::count());

        $passed = $this->from('/partner')->post(route('forms.submit', 'partnership-inquiry'), [
            'company_name' => 'PT Cloud Partner',
            'website' => 'https://cloudpartner.id',
            'contact_name' => 'Siti Aminah',
            'email' => 'siti@cloudpartner.id',
            'partnership_type' => 'corporate',
            'message' => 'Sponsoring next cloud meetup.',
            'gdpr_consent' => '1',
        ]);

        $passed->assertRedirect('/partner');
        $passed->assertSessionHas('success');
        $this->assertSame(1, FormEntry::count());

        $entry = FormEntry::firstOrFail();
        $this->assertSame('PT Cloud Partner', $entry->data['company_name']);
        $this->assertSame('corporate', $entry->data['partnership_type']);
        $this->assertSame('1', (string) $entry->data['gdpr_consent']);
    }
}
