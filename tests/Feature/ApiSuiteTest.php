<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\CustomPostType;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Webhook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSuiteTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'administrator',
            'description' => 'Full access to all CMS features.',
            'is_super_admin' => true,
        ]);

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole($adminRole);

        // Create initial dummy page & CPT for route resolution
        Page::create([
            'title' => 'Test Page',
            'slug' => 'test-page',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $this->admin->id,
        ]);

        CustomPostType::create([
            'name' => 'Products',
            'singular_label' => 'Product',
            'plural_label' => 'Products',
            'slug' => 'products',
            'is_active' => true,
            'publicly_queryable' => true,
            'show_in_rest' => true,
        ]);
    }

    /**
     * Test public read-only API endpoints return HTTP 200
     */
    public function test_public_api_endpoints_return_success(): void
    {
        $this->getJson('/api/v1/pages')->assertStatus(200);
        $this->getJson('/api/v1/pages/test-page')->assertStatus(200);
        $this->getJson('/api/v1/cpt/products')->assertStatus(200);
        $this->getJson('/api/v1/menus')->assertStatus(200);
        $this->getJson('/api/v1/taxonomies')->assertStatus(200);
        $this->getJson('/api/v1/settings/public')->assertStatus(200);
        $this->getJson('/api/v1/redirects')->assertStatus(200);
        $this->getJson('/api/v1/openapi.json')->assertStatus(200);
    }

    /**
     * Test admin management API endpoints return HTTP 200 for authenticated admin
     */
    public function test_admin_api_endpoints_return_success(): void
    {
        $this->actingAs($this->admin);

        // Schema & Content Management
        $this->getJson('/api/v1/admin/cpt')->assertStatus(200);
        $this->getJson('/api/v1/admin/cpt/products/entries')->assertStatus(200);
        $this->getJson('/api/v1/admin/pages')->assertStatus(200);

        // Menus, Forms, Taxonomies
        $this->getJson('/api/v1/admin/menus')->assertStatus(200);
        $this->getJson('/api/v1/admin/forms')->assertStatus(200);
        $this->getJson('/api/v1/admin/taxonomies')->assertStatus(200);

        // System Settings, Users, Roles, Activity Logs
        $this->getJson('/api/v1/admin/settings')->assertStatus(200);
        $this->getJson('/api/v1/admin/settings/general')->assertStatus(200);
        $this->getJson('/api/v1/admin/users')->assertStatus(200);
        $this->getJson('/api/v1/admin/roles')->assertStatus(200);
        $this->getJson('/api/v1/admin/activity-logs')->assertStatus(200);

        // Plugins, Themes, Webhooks, Redirects, Email Templates, Indexing Logs
        $this->getJson('/api/v1/admin/plugins')->assertStatus(200);
        $this->getJson('/api/v1/admin/themes')->assertStatus(200);
        $this->getJson('/api/v1/admin/webhooks')->assertStatus(200);
        $this->getJson('/api/v1/admin/redirects')->assertStatus(200);
        $this->getJson('/api/v1/admin/email-templates')->assertStatus(200);
        $this->getJson('/api/v1/admin/seo/indexing-logs')->assertStatus(200);
    }

    public function test_admin_api_rejects_mcp_tokens_inactive_owners_and_unauthorized_roles(): void
    {
        $subscriberRole = Role::create([
            'name' => 'Subscriber',
            'slug' => 'subscriber',
            'is_super_admin' => false,
        ]);

        $subscriber = User::factory()->create(['is_active' => true]);
        $subscriber->assignRole($subscriberRole);

        // Chatbot / MCP read-only token must be blocked from /api/v1/admin/*
        $mcpToken = ApiToken::generateFor(
            $this->admin,
            '[MCP] Chatbot',
            ApiToken::mcpReadOnlyAbilities()
        );
        $this->withHeader('Authorization', 'Bearer '.$mcpToken['plaintext'])
            ->getJson('/api/v1/admin/users')
            ->assertStatus(403);

        // Low-privilege user with ['admin'] ability but without users.view permission must get 403
        $subToken = ApiToken::generateFor($subscriber, 'Sub Token', ['admin']);
        $this->withHeader('Authorization', 'Bearer '.$subToken['plaintext'])
            ->getJson('/api/v1/admin/users')
            ->assertStatus(403);

        // Deactivated Super Admin token must immediately return 401
        $inactiveAdmin = User::factory()->create(['is_active' => false]);
        $inactiveAdmin->assignRole(Role::where('slug', 'administrator')->first());
        $inactiveToken = ApiToken::generateFor($inactiveAdmin, 'Admin Token', ['*']);
        $this->withHeader('Authorization', 'Bearer '.$inactiveToken['plaintext'])
            ->getJson('/api/v1/admin/pages')
            ->assertStatus(401);
    }

    public function test_api_login_blocks_low_privilege_users_and_sets_token_expiry(): void
    {
        $subscriber = User::factory()->create([
            'email' => 'sub@example.com',
            'password' => 'password123',
            'is_active' => true,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'sub@example.com',
            'password' => 'password123',
        ])->assertStatus(403);

        $this->admin->update(['password' => 'adminpass123']);
        $res = $this->postJson('/api/v1/auth/login', [
            'email' => $this->admin->email,
            'password' => 'adminpass123',
        ]);

        $res->assertStatus(200)
            ->assertJsonStructure(['token', 'expires_at', 'user']);
        $this->assertNotNull($res->json('expires_at'));
    }

    public function test_wildcard_cors_does_not_allow_credentials_or_reflect_arbitrary_origin(): void
    {
        Setting::set('api_cors_origins', '*', 'api', 'string');

        $res = $this->withHeader('Origin', 'https://evil.example')
            ->getJson('/api/v1/pages');

        $res->assertStatus(200);
        $this->assertSame('*', $res->headers->get('Access-Control-Allow-Origin'));
        $this->assertNull($res->headers->get('Access-Control-Allow-Credentials'));
    }

    public function test_webhooks_block_ssrf_and_hide_signing_secret(): void
    {
        $this->actingAs($this->admin);

        // Private / metadata URLs must be rejected with 422
        $this->postJson('/api/v1/admin/webhooks', [
            'name' => 'Metadata SSRF',
            'url' => 'http://169.254.169.254/latest/meta-data/',
            'events' => ['form.submitted'],
        ])->assertStatus(422);

        $this->postJson('/api/v1/admin/webhooks', [
            'name' => 'Alibaba IMDS SSRF',
            'url' => 'http://100.100.100.200/latest/meta-data/',
            'events' => ['form.submitted'],
        ])->assertStatus(422);

        // Valid public URL succeeds, populates signing_secret in DB, and hides signing_secret in JSON
        $res = $this->postJson('/api/v1/admin/webhooks', [
            'name' => 'Public Hook',
            'url' => 'https://hooks.example.org/receive',
            'events' => ['form.submitted'],
        ]);

        $res->assertStatus(201);
        $this->assertArrayNotHasKey('signing_secret', $res->json('data'));
        $webhook = Webhook::firstOrFail();
        $this->assertNotEmpty($webhook->signing_secret);
    }

    public function test_redirects_reject_javascript_and_data_schemes_and_public_endpoints_strip_sensitive_data(): void
    {
        $this->actingAs($this->admin);

        $this->postJson('/api/v1/admin/redirects', [
            'from_path' => '/xss',
            'to_url' => 'javascript:alert(1)',
        ])->assertStatus(422);

        $this->postJson('/api/v1/admin/redirects', [
            'from_path' => '/data-xss',
            'to_url' => 'data:text/html,<script>alert(1)</script>',
        ])->assertStatus(422);

        $this->postJson('/api/v1/admin/redirects', [
            'from_path' => '/old-url',
            'to_url' => '/new-url',
            'status_code' => 301,
            'is_active' => true,
        ])->assertStatus(201);

        $this->getJson('/api/v1/redirects')
            ->assertStatus(200)
            ->assertJsonFragment(['from_path' => '/old-url', 'to_url' => '/new-url']);

        // Public menus must strip internal route & permission metadata
        MenuItem::create([
            'title' => 'Internal Users',
            'route' => 'admin.users.index',
            'permission' => 'users.view',
            'order' => 1,
            'is_active' => true,
        ]);

        $menuRes = $this->getJson('/api/v1/menus')->assertStatus(200);
        $firstMenu = $menuRes->json('data.0');
        $this->assertArrayNotHasKey('permission', $firstMenu);
        $this->assertArrayNotHasKey('route', $firstMenu);

        // Public media must exclude form submission uploads
        $publicMedia = Media::create([
            'filename' => 'banner.jpg',
            'original_filename' => 'banner.jpg',
            'mime_type' => 'image/jpeg',
            'file_extension' => 'jpg',
            'size' => 1024,
            'path' => 'media/banner.jpg',
            'title' => 'Hero Banner',
            'uploaded_by' => $this->admin->id,
        ]);
        $formMedia = Media::create([
            'filename' => 'cv.pdf',
            'original_filename' => 'cv.pdf',
            'mime_type' => 'application/pdf',
            'file_extension' => 'pdf',
            'size' => 2048,
            'path' => 'form-submissions/cv.pdf',
            'title' => 'Form Upload - cv.pdf',
            'uploaded_by' => $this->admin->id,
        ]);

        $this->getJson('/api/v1/media/'.$publicMedia->id)->assertStatus(200);
        $this->getJson('/api/v1/media/'.$formMedia->id)->assertStatus(404);
    }
}
