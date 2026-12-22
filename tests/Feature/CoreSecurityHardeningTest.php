<?php

namespace Tests\Feature;

use App\Livewire\Admin\IconLibrariesSettings;
use App\Livewire\Admin\Tools\BackupManager;
use App\Mcp\Resources\DatabaseSchemaResource;
use App\Mcp\Resources\RouteMapResource;
use App\Mcp\Resources\SkillResource;
use App\Mcp\Tools\Schema\CreateCptTool;
use App\Models\ApiToken;
use App\Models\Form;
use App\Models\FormField;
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
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Laravel\Mcp\Request as McpRequest;
use Livewire\Livewire;
use Plugins\Posts\Livewire\PostForm;
use Plugins\Posts\Providers\PostsServiceProvider;
use Symfony\Component\HttpKernel\Exception\HttpException;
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

    public function test_non_admin_with_user_crud_cannot_assign_or_modify_any_role_ids_without_role_assignment_permission(): void
    {
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator', 'is_super_admin' => true]);
        $managerRole = Role::create(['name' => 'UserManager', 'slug' => 'user-manager', 'is_super_admin' => false]);
        $editorRole = Role::create(['name' => 'Editor', 'slug' => 'editor', 'is_super_admin' => false]);

        $createPerm = Permission::create(['name' => 'users.create', 'module' => 'users', 'action' => 'create', 'source' => 'core']);
        $editPerm = Permission::create(['name' => 'users.edit', 'module' => 'users', 'action' => 'edit', 'source' => 'core']);
        $assignRolePerm = Permission::create(['name' => 'roles.assign-permissions', 'module' => 'roles', 'action' => 'assign-permissions', 'source' => 'core']);

        $managerRole->permissions()->attach([$createPerm->id, $editPerm->id]);

        $manager = User::factory()->create(['is_active' => true]);
        $manager->roles()->attach($managerRole->id);
        $token = ApiToken::generateFor($manager, 'mgr-token', ['admin']);

        // Cannot assign even a non-super-admin role without roles.assign-permissions
        $this->withHeader('Authorization', 'Bearer '.$token['plaintext'])
            ->postJson('/api/v1/admin/users', [
                'name' => 'New Editor',
                'email' => 'neweditor@example.com',
                'password' => 'Str0ngPass!2026',
                'role_ids' => [$editorRole->id],
            ])
            ->assertStatus(403);

        // Once granted roles.assign-permissions, can assign Editor role, but still blocked from Administrator
        $managerRole->permissions()->attach($assignRolePerm->id);

        $this->withHeader('Authorization', 'Bearer '.$token['plaintext'])
            ->postJson('/api/v1/admin/users', [
                'name' => 'Escalated Admin',
                'email' => 'escalated@example.com',
                'password' => 'Str0ngPass!2026',
                'role_ids' => [$adminRole->id],
            ])
            ->assertStatus(403);

        $this->withHeader('Authorization', 'Bearer '.$token['plaintext'])
            ->postJson('/api/v1/admin/users', [
                'name' => 'Legit Editor',
                'email' => 'legiteditor@example.com',
                'password' => 'Str0ngPass!2026',
                'role_ids' => [$editorRole->id],
            ])
            ->assertStatus(201);
    }

    public function test_forgot_password_returns_identical_200_response_even_when_mail_transport_throws(): void
    {
        $adminPath = trim((string) config('admin.path', 'ctrlpanel'), '/');
        $registered = User::factory()->create([
            'email' => 'pentest@admin.com',
            'is_active' => true,
        ]);

        // Simulate broken outbound mail transport throwing an unhandled exception on send
        Notification::shouldReceive('send')
            ->andThrow(new \RuntimeException('SMTP connection refused'));

        $unregisteredJson = $this->postJson("/{$adminPath}/forgot-password", [
            'email' => 'not-a-user-xyz@example.invalid',
        ]);
        $registeredJson = $this->postJson("/{$adminPath}/forgot-password", [
            'email' => $registered->email,
        ]);

        $unregisteredJson->assertStatus(200);
        $registeredJson->assertStatus(200);
        $this->assertSame($unregisteredJson->getContent(), $registeredJson->getContent());
    }

    public function test_public_rest_and_web_forms_enforce_captcha_verification_when_configured(): void
    {
        config([
            'services.recaptcha.site_key' => 'prod-site-key',
            'services.recaptcha.secret_key' => '', // missing secret must fail closed
        ]);

        $form = Form::create([
            'name' => 'Download Playbook',
            'slug' => 'download-playbook',
            'is_active' => true,
            'form_type' => 'standard',
            'spam_protection' => [
                'honeypot' => true,
                'captcha_provider' => 'recaptcha_v2',
            ],
        ]);
        FormField::create([
            'form_id' => $form->id,
            'field_id' => 'email',
            'label' => 'Email',
            'type' => 'email',
            'is_required' => true,
            'order' => 0,
        ]);

        // REST submission without captcha token -> 422
        $this->postJson('/api/v1/forms/download-playbook/submit', [
            'email' => 'probe@example.com',
        ])->assertStatus(422);

        // AJAX/web submission with dummy token & unconfigured secret -> 422 (fail-closed)
        $this->postJson('/forms/download-playbook/ajax', [
            'email' => 'probe@example.com',
            'g-recaptcha-response' => 'qa-token-0001',
        ])->assertStatus(422);

        $this->assertSame(0, $form->entries()->count());
    }

    public function test_mcp_blocks_zero_permission_editor_and_redacts_internal_engineering_resources(): void
    {
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator', 'is_super_admin' => true]);
        $zeroPermEditorRole = Role::create(['name' => 'Editor', 'slug' => 'editor', 'is_super_admin' => false]);
        $contentEditorRole = Role::create(['name' => 'ContentEditor', 'slug' => 'content-editor', 'is_super_admin' => false]);

        $pagesView = Permission::create(['name' => 'pages.view', 'module' => 'pages', 'action' => 'view', 'source' => 'core']);
        $contentEditorRole->permissions()->attach($pagesView->id);

        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole->id);

        $zeroEditor = User::factory()->create(['is_active' => true]);
        $zeroEditor->roles()->attach($zeroPermEditorRole->id);

        $contentEditor = User::factory()->create(['is_active' => true]);
        $contentEditor->roles()->attach($contentEditorRole->id);

        // 1. Zero-permission Editor cannot even initialize /mcp/cms via HTTP
        $zeroToken = ApiToken::generateFor($zeroEditor, 'zero-editor-mcp', ApiToken::mcpEditorAbilities());
        $this->withHeader('Authorization', 'Bearer '.$zeroToken['plaintext'])
            ->postJson('/mcp/cms', [
                'jsonrpc' => '2.0',
                'id' => 1,
                'method' => 'initialize',
                'params' => [
                    'protocolVersion' => '2024-11-05',
                    'capabilities' => [],
                    'clientInfo' => ['name' => 'probe', 'version' => '1.0'],
                ],
            ])
            ->assertStatus(403);

        // 2. Content Editor with mcp.read is blocked from DatabaseSchemaResource, RouteMapResource, and CreateCptTool
        $contentToken = ApiToken::generateFor($contentEditor, 'content-editor-mcp', ApiToken::mcpEditorAbilities());
        request()->attributes->set('api_token', $contentToken['model']);
        try {
            try {
                (new DatabaseSchemaResource)->handle(new McpRequest([]));
                $this->fail('Expected 403 for DatabaseSchemaResource on ContentEditor token.');
            } catch (HttpException $e) {
                $this->assertSame(403, $e->getStatusCode());
            }

            try {
                (new RouteMapResource)->handle(new McpRequest([]));
                $this->fail('Expected 403 for RouteMapResource on ContentEditor token.');
            } catch (HttpException $e) {
                $this->assertSame(403, $e->getStatusCode());
            }

            try {
                (new CreateCptTool)->handle(new McpRequest(['name' => 'Rogue CPT']));
                $this->fail('Expected 403 for CreateCptTool on ContentEditor token.');
            } catch (HttpException $e) {
                $this->assertSame(403, $e->getStatusCode());
            }
        } finally {
            request()->attributes->remove('api_token');
        }

        // 3. Admin MCP token can read DatabaseSchemaResource & SkillResource, with sensitive tables & disk paths stripped
        $adminToken = ApiToken::generateFor($admin, 'admin-mcp', ApiToken::mcpFullAbilities());
        request()->attributes->set('api_token', $adminToken['model']);
        try {
            $schemaText = (string) (new DatabaseSchemaResource)->handle(new McpRequest([]))->content();
            $this->assertStringContainsString('`pages`', $schemaText);
            $this->assertStringNotContainsString('Database:', $schemaText);
            $this->assertStringNotContainsString('`api_tokens`', $schemaText);
            $this->assertStringNotContainsString('`password_reset_tokens`', $schemaText);
            $this->assertStringNotContainsString('`sessions`', $schemaText);
            $this->assertStringNotContainsString('`webhooks`', $schemaText);
            $this->assertStringNotContainsString('`webhook_deliveries`', $schemaText);

            $missingSkillText = (string) (new SkillResource)->handle(new McpRequest(['skillName' => 'form-system']))->content();
            $this->assertStringNotContainsString('docs/ai-skills', $missingSkillText);
        } finally {
            request()->attributes->remove('api_token');
        }
    }
}
