<?php

namespace Tests\Feature;

use App\Livewire\Admin\MediaPicker;
use App\Livewire\Admin\TiptapMediaPicker;
use App\Models\Media;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MediaPickerModalTest extends TestCase
{
    use RefreshDatabase;

    protected function createAuthorizedAdmin(): User
    {
        $user = User::factory()->create();
        $role = Role::firstOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Admin', 'is_super_admin' => true]
        );
        $user->roles()->attach($role->id);

        foreach (['media.view', 'media.upload', 'media.edit', 'media.delete'] as $permSlug) {
            [$module, $action] = explode('.', $permSlug);
            $perm = Permission::firstOrCreate(
                ['slug' => $permSlug],
                ['name' => $permSlug, 'module' => $module, 'action' => $action]
            );
            $role->permissions()->syncWithoutDetaching([$perm->id]);
        }

        return $user->fresh();
    }

    public function test_selecting_media_populates_wordpress_attachment_details_and_saves_metadata(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $admin = $this->createAuthorizedAdmin();

        $media = app(\App\Services\MediaService::class)->upload(
            UploadedFile::fake()->image('hero-banner.png', 800, 600),
            ['title' => 'Hero Banner', 'alt_text' => 'Old Alt', 'uploaded_by' => $admin->id]
        );

        Livewire::actingAs($admin)
            ->test(MediaPicker::class, ['field' => 'hero_bg', 'showModal' => true])
            ->assertSee('Attachment Details')
            ->assertSee('Showing')
            ->call('selectMedia', $media->id)
            ->assertSet('selectedMediaId', $media->id)
            ->assertSet('detailAltText', 'Old Alt')
            ->set('detailAltText', 'Accessible Hero Banner Alt')
            ->set('detailTitle', 'Updated Title')
            ->set('detailDescription', 'WordPress style description')
            ->call('saveSelectedDetails')
            ->assertSet('detailsSaved', true);

        $media->refresh();
        $this->assertSame('Accessible Hero Banner Alt', $media->getRawOriginal('alt_text'));
        $this->assertSame('Updated Title', $media->title);
        $this->assertSame('WordPress style description', $media->description);
    }

    public function test_instant_upload_adds_to_library_selects_item_and_allows_single_click_confirm(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $admin = $this->createAuthorizedAdmin();

        $file = UploadedFile::fake()->image('uploaded-direct.png', 1024, 768);

        $component = Livewire::actingAs($admin)
            ->test(MediaPicker::class, ['field' => 'story_cover', 'showModal' => true])
            ->set('activeTab', 'upload')
            ->set('uploadFiles', [$file])
            ->assertSet('activeTab', 'library')
            ->assertNotSet('selectedMediaId', null);

        $uploadedId = $component->get('selectedMediaId');
        $this->assertDatabaseHas('media', ['id' => $uploadedId, 'original_filename' => 'uploaded-direct.png']);
        $this->assertNotNull($component->get('selectedMediaDetails'));

        $component->call('confirmSelection')
            ->assertDispatched('media-selected', field: 'story_cover', mediaId: $uploadedId)
            ->assertSet('showModal', false);
    }

    public function test_tiptap_media_picker_supports_instant_upload_and_inspector(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $admin = $this->createAuthorizedAdmin();

        $file = UploadedFile::fake()->image('inline-article.png', 640, 480);

        $component = Livewire::actingAs($admin)
            ->test(TiptapMediaPicker::class)
            ->call('openModal')
            ->set('activeTab', 'upload')
            ->set('uploadFiles', [$file])
            ->assertSet('activeTab', 'library')
            ->assertNotSet('selectedMediaId', null);

        $uploaded = Media::find($component->get('selectedMediaId'));
        $this->assertNotNull($uploaded);

        $component->call('confirmSelection')
            ->assertDispatched('tiptap-media-selected')
            ->assertSet('showModal', false);
    }

    public function test_delete_selected_media_removes_record_and_clears_inspector(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $admin = $this->createAuthorizedAdmin();

        $media = app(\App\Services\MediaService::class)->upload(
            UploadedFile::fake()->image('trash-me.png', 400, 400),
            ['uploaded_by' => $admin->id]
        );

        Livewire::actingAs($admin)
            ->test(MediaPicker::class, ['field' => 'thumb', 'showModal' => true])
            ->call('selectMedia', $media->id)
            ->call('deleteSelectedMedia')
            ->assertSet('selectedMediaId', null)
            ->assertSet('selectedMediaDetails', null)
            ->assertDispatched('media-deleted');

        $this->assertSoftDeleted('media', ['id' => $media->id]);
    }
}
