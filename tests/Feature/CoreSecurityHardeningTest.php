<?php

namespace Tests\Feature;

use App\Livewire\Admin\IconLibrariesSettings;
use App\Livewire\Admin\Tools\BackupManager;
use App\Models\ApiToken;
use App\Models\Page;
use App\Models\Permission;
use App\Models\Plugin;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\ContentSanitizerService;
use App\Services\MediaService;
use App\Support\SafeUrlValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Plugins\Posts\Livewire\PostForm;
use Plugins\Posts\Providers\PostsServiceProvider;
use Tests\TestCase;

class CoreSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function activatePostsPlugin(): void
    {
        Plugin::updateOrCreate(
            ['slug' => 'posts'],
            [
                'name' => 'Blog Posts',
                'version' => '1.0.0',
                'provider' => PostsServiceProvider::class,
                'is_active' => true,
            ]
        );
        app()->register(PostsServiceProvider::class);
        $this->artisan('migrate', [
            '--path' => base_path('plugins/posts/database/migrations'),
            '--realpath' => true,
            '--force' => true,
        ]);
        app('router')->getRoutes()->refreshNameLookups();
    }

    public function test_unauthenticated_and_low_privilege_requests_to_posts_admin_api_are_blocked(): void
    {
        $this->activatePostsPlugin();

        $this->getJson('/api/v1/admin/posts')->assertStatus(401);
        $this->postJson('/api/v1/admin/posts', ['title' => 'Pwned'])->assertStatus(401);

        $subscriberRole = Role::create([
            'name' => 'Subscriber',
            'slug' => 'subscriber',
            'is_super_admin' => false,
        ]);
        $subscriber = User::factory()->create(['is_active' => true]);
        $subscriber->roles()->attach($subscriberRole->id);

        $minted = ApiToken::generateFor($subscriber, 'test-sub', ['admin']);

        $this->withHeader('Authorization', 'Bearer '.$minted['plaintext'])
            ->getJson('/api/v1/admin/posts')
            ->assertStatus(403);
    }

    public function test_low_privilege_user_cannot_mint_api_token_or_escalate_to_super_admin(): void
    {
        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'administrator',
            'is_super_admin' => true,
        ]);
        $authorRole = Role::create([
            'name' => 'Author',
            'slug' => 'author',
            'is_super_admin' => false,
        ]);

        $author = User::factory()->create([
            'email' => 'author@example.com',
            'password' => 'StrongPass123!',
            'is_active' => true,
        ]);
        $author->roles()->attach($authorRole->id);

        // Low-privilege author without api-tokens.create cannot mint Bearer tokens via /api/v1/auth/login
        $this->postJson('/api/v1/auth/login', [
            'email' => 'author@example.com',
            'password' => 'StrongPass123!',
        ])->assertStatus(403);

        // Chatbot read-only MCP token is blocked from /api/v1/admin/*
        $superAdmin = User::factory()->create(['is_active' => true]);
        $superAdmin->roles()->attach($adminRole->id);
        $chatbotToken = ApiToken::generateFor($superAdmin, 'chatbot', ['mcp.connect', 'mcp.read']);

        $this->withHeader('Authorization', 'Bearer '.$chatbotToken['plaintext'])
            ->getJson('/api/v1/admin/users')
            ->assertStatus(403);

        // Even an editor with users.edit cannot assign an is_super_admin role via API
        $usersEditPerm = Permission::create(['name' => 'users.edit', 'module' => 'users', 'action' => 'edit', 'source' => 'core']);
        $authorRole->permissions()->attach($usersEditPerm->id);
        $authorAdminToken = ApiToken::generateFor($author, 'author-rest', ['admin']);

        $this->withHeader('Authorization', 'Bearer '.$authorAdminToken['plaintext'])
            ->putJson("/api/v1/admin/users/{$author->id}", [
                'name' => 'Escalated Author',
                'role_ids' => [$adminRole->id],
            ])
            ->assertStatus(403);

        $this->assertFalse($author->fresh()->isSuperAdmin());
    }

    public function test_media_service_and_api_reject_dangerous_php_and_html_uploads(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);

        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'administrator',
            'is_super_admin' => true,
        ]);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole->id);
        $token = ApiToken::generateFor($admin, 'admin', ['*']);

        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1; ?>');
        $htmlFile = UploadedFile::fake()->createWithContent('xss.html', '<script>alert(1)</script>');

        $this->withHeader('Authorization', 'Bearer '.$token['plaintext'])
            ->postJson('/api/v1/admin/media/upload', ['file' => $phpFile])
            ->assertStatus(422);

        $this->withHeader('Authorization', 'Bearer '.$token['plaintext'])
            ->postJson('/api/v1/admin/media/upload', ['file' => $htmlFile])
            ->assertStatus(422);

        $this->expectException(\InvalidArgumentException::class);
        app(MediaService::class)->upload($htmlFile);
    }

    public function test_safe_url_validator_blocks_loopback_private_and_alibaba_imds_ips(): void
    {
        $blockedUrls = [
            'http://127.0.0.1/admin',
            'http://localhost:8080/test',
            'http://169.254.169.254/latest/meta-data/',
            'http://100.100.100.200/latest/meta-data/',
            'http://172.26.130.34/',
            'http://10.0.0.5/internal',
            'http://192.168.1.1/',
            'http://[::1]/',
            'file:///etc/passwd',
            'javascript:alert(1)',
        ];

        foreach ($blockedUrls as $url) {
            $this->assertFalse(SafeUrlValidator::isSafe($url), "Expected SSRF validator to block: {$url}");
        }

        $this->assertTrue(SafeUrlValidator::isSafe('https://8.8.8.8/webhook'));
    }

    public function test_content_sanitizer_strips_xss_vectors_while_preserving_safe_formatting(): void
    {
        $sanitizer = app(ContentSanitizerService::class);

        $dirty = '<h1>Judul &ldquo;Utama&rdquo;</h1>'
            .'<p onclick="alert(1)">Halo <b>Dunia</b><br>Baris 2</p>'
            .'<script>fetch("/steal")</script>'
            .'<img src="x" onerror="alert(2)">'
            .'<a href="javascript:alert(3)">Klik</a>'
            .'<iframe src="https://evil.example/frame"></iframe>';

        $clean = $sanitizer->sanitize($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('evil.example', $clean);
        $this->assertStringContainsString('<h2>', $clean);
        $this->assertStringContainsString('<strong>Dunia</strong>', $clean);
        $this->assertStringContainsString('Baris 2', $clean);
    }

    public function test_backup_manager_and_icon_library_traversal_are_blocked(): void
    {
        $viewPerm = Permission::create(['name' => 'settings.view', 'module' => 'settings', 'action' => 'view', 'source' => 'core']);
        $editPerm = Permission::create(['name' => 'settings.edit', 'module' => 'settings', 'action' => 'edit', 'source' => 'core']);

        $viewerRole = Role::create(['name' => 'Viewer', 'slug' => 'viewer', 'is_super_admin' => false]);
        $viewerRole->permissions()->attach($viewPerm->id);
        $viewer = User::factory()->create(['is_active' => true]);
        $viewer->roles()->attach($viewerRole->id);

        // Read-only settings.view user cannot mount or call BackupManager
        $this->actingAs($viewer);
        Livewire::test(BackupManager::class)->assertForbidden();

        // Editor with settings.edit cannot use path traversal in IconLibrariesSettings::deleteLibrary
        $editorRole = Role::create(['name' => 'SettingsEditor', 'slug' => 'settings-editor', 'is_super_admin' => false]);
        $editorRole->permissions()->attach([$viewPerm->id, $editPerm->id]);
        $editor = User::factory()->create(['is_active' => true]);
        $editor->roles()->attach($editorRole->id);

        $this->actingAs($editor);
        Livewire::test(IconLibrariesSettings::class)
            ->call('deleteLibrary', '../../composer')
            ->assertStatus(422);

        $this->assertFileExists(base_path('composer.json'));
    }

    public function test_post_form_rejects_malicious_editing_locale_sql_injection_payload(): void
    {
        $this->activatePostsPlugin();

        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator', 'is_super_admin' => true]);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole->id);

        Setting::set('available_locales', 'en,id');
        Setting::set('default_locale', 'en');

        $this->actingAs($admin);

        // Attempting to inject SQL into editingLocale must be rejected or safely neutralized without SQL syntax errors
        $component = Livewire::test(PostForm::class);
        try {
            $component->set('editingLocale', "id\"')) OR 1=1 -- ")
                ->set('title', 'Test Post');
        } catch (\Throwable $e) {
            $this->assertStringNotContainsStringIgnoringCase('SQLSTATE', $e->getMessage());
        }

        $this->assertNotSame("id\"')) OR 1=1 -- ", $component->get('editingLocale'));
    }

    public function test_sitemap_ignores_poisoned_host_header_and_deactivated_user_loses_access(): void
    {
        config(['app.url' => 'https://csi.ctizen.id']);
        Setting::set('seo_sitemap_enabled', true, 'seo', 'boolean');

        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator', 'is_super_admin' => true]);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole->id);

        Page::create([
            'title' => 'About',
            'slug' => 'about',
            'status' => 'published',
            'published_at' => now()->subMinute(),
            'author_id' => $admin->id,
        ]);

        $resp = $this->withHeaders(['Host' => 'evil-attacker.example'])->get('/sitemap.xml');
        $resp->assertStatus(200);
        $this->assertStringNotContainsString('evil-attacker.example', $resp->getContent());
        $this->assertStringContainsString('csi.ctizen.id', $resp->getContent());

        // Deactivating user revokes tokens and blocks API access immediately
        $minted = ApiToken::generateFor($admin, 'active-tok', ['*']);
        $admin->update(['is_active' => false]);

        $this->withHeader('Authorization', 'Bearer '.$minted['plaintext'])
            ->getJson('/api/v1/me')
            ->assertStatus(401);
    }
}
