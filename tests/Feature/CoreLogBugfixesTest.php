<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\PageForm;
use App\Models\EmailTemplate;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\Plugin;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\PasswordResetNotification;
use App\Services\PluginLoader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Plugins\Posts\Models\Category;
use Plugins\Posts\Models\Post;
use Plugins\Posts\Models\PostAuthor;
use Tests\TestCase;

class CoreLogBugfixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_notification_renders_and_sends_with_email_template(): void
    {
        EmailTemplate::create([
            'key_name' => 'password_reset',
            'name' => 'Password Reset',
            'subject' => 'Reset Password — {{ site.name }}',
            'body_html' => '<p>Halo {{ user.name }}, <a href="{{ reset_url }}">Reset</a></p>',
            'body_text' => 'Halo {{ user.name }}, buka {{ reset_url }}',
            'is_system' => true,
        ]);

        $user = User::factory()->create([
            'name' => 'Fredo',
            'email' => 'fredo@example.com',
        ]);

        $notification = new PasswordResetNotification('token-123');
        $mail = $notification->toMail($user);

        $this->assertSame(['emails.template', 'emails.template-text'], $mail->view);
        $this->assertStringContainsString('Reset Password', (string) $mail->subject);
        $this->assertStringContainsString('token-123', (string) ($mail->viewData['html'] ?? ''));

        // Actually deliver through Laravel's MailChannel (previously crashed with MailMessage::html())
        Notification::sendNow($user, $notification);
        $this->assertTrue(true);
    }

    public function test_posts_api_endpoints_eager_load_categories_without_relation_exception(): void
    {
        Plugin::create([
            'name' => 'Posts',
            'slug' => 'posts',
            'version' => '1.0.0',
            'provider' => 'Plugins\\Posts\\Providers\\PostsServiceProvider',
            'is_active' => true,
        ]);
        app(PluginLoader::class)->boot();
        $this->artisan('migrate', [
            '--path' => base_path('plugins/posts/database/migrations'),
            '--realpath' => true,
            '--force' => true,
        ]);
        app('router')->getRoutes()->refreshNameLookups();

        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator', 'is_super_admin' => true]);
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole($adminRole);
        $author = PostAuthor::create(['name' => $user->name, 'slug' => 'author-1', 'email' => $user->email]);
        $category = Category::create(['name' => 'Cloud', 'slug' => 'cloud']);

        $post = Post::create([
            'title' => 'Cloud Architecture',
            'slug' => 'cloud-architecture',
            'content' => 'Body',
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
        $post->categories()->attach($category->id);

        $this->getJson('/api/v1/posts')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.data.0.categories.0.slug', 'cloud');

        $this->getJson('/api/v1/posts?category=cloud')
            ->assertOk()
            ->assertJsonPath('data.data.0.slug', 'cloud-architecture');

        $this->getJson('/api/v1/posts/cloud-architecture')
            ->assertOk()
            ->assertJsonPath('data.categories.0.slug', 'cloud');

        $this->actingAs($user)->getJson('/api/v1/admin/posts')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.data.0.categories.0.slug', 'cloud');

        $created = $this->actingAs($user)->postJson('/api/v1/admin/posts', [
            'title' => 'Second Post',
            'category_id' => $category->id,
        ]);
        $created->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.categories.0.id', $category->id);

        $createdId = $created->json('data.id');
        $this->actingAs($user)->putJson("/api/v1/admin/posts/{$createdId}", [
            'title' => 'Second Post Updated',
            'category_ids' => [$category->id],
        ])->assertOk()
            ->assertJsonPath('data.categories.0.id', $category->id);
    }

    public function test_repeater_entry_view_and_page_form_handle_string_and_empty_json_values(): void
    {
        $role = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin', 'is_super_admin' => true]);
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        Setting::set('available_locales', 'en,id', 'string', 'languages');
        Setting::set('default_locale', 'en', 'string', 'languages');

        $page = Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $user->id,
        ]);

        PageBlock::create([
            'page_id' => $page->id,
            'name' => 'missions',
            'type' => 'repeater',
            'label' => 'Missions',
            'value' => '[]',
            'translations' => [
                'id' => ['value' => '[]'],
            ],
            'order' => 0,
            'is_active' => true,
        ]);

        Livewire::test(PageForm::class, ['page' => $page])
            ->call('switchLocale', 'id')
            ->assertStatus(200);

        $rendered = view('livewire.admin.pages.blocks.entry.repeater', [
            'block' => ['name' => 'missions', 'type' => 'repeater', 'value' => '[]', 'options' => [], 'children' => []],
            'index' => 0,
        ])->render();

        $this->assertStringContainsString('Items (0)', $rendered);
    }

    public function test_forgot_and_reset_password_pages_use_admin_auth_style(): void
    {
        $forgot = $this->get(route('password.request'));
        $forgot->assertOk()
            ->assertSee('login-body', false)
            ->assertSee('input-field', false)
            ->assertSee('id="themeToggleBtn"', false)
            ->assertSee('Send Reset Link');

        $reset = $this->get(route('password.reset', ['token' => 'sample-token', 'email' => 'admin@example.com']));
        $reset->assertOk()
            ->assertSee('login-body', false)
            ->assertSee('input-field', false)
            ->assertSee('id="themeToggleBtn"', false)
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false);
    }
}
