<?php

use App\Livewire\Admin\Cpt\Entries\EntryForm;
use App\Models\CptEntry;
use App\Models\CustomPostType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('repeater relationship subfield resolves top-level target_post_type slug and lists all published target entries', function () {
    $role = Role::create([
        'name' => 'Super Admin',
        'slug' => 'super-admin',
        'is_super_admin' => true,
    ]);
    $user = User::factory()->create();
    $user->assignRole($role);
    $this->actingAs($user);

    $alliancesCpt = CustomPostType::create([
        'name' => 'Technology Alliances',
        'singular_label' => 'Technology Alliance',
        'plural_label' => 'Technology Alliances',
        'slug' => 'technology-alliances',
        'is_active' => true,
    ]);

    $couchbase = CptEntry::create([
        'post_type_id' => $alliancesCpt->id,
        'title' => 'Couchbase',
        'slug' => 'couchbase',
        'status' => 'published',
        'author_id' => $user->id,
    ]);

    $alibaba = CptEntry::create([
        'post_type_id' => $alliancesCpt->id,
        'title' => 'Alibaba Cloud',
        'slug' => 'alibaba-cloud',
        'status' => 'published',
        'author_id' => $user->id,
    ]);

    $archivedVendor = CptEntry::create([
        'post_type_id' => $alliancesCpt->id,
        'title' => 'NetApp',
        'slug' => 'netapp',
        'status' => 'archived',
        'author_id' => $user->id,
    ]);

    $solutionsCpt = CustomPostType::create([
        'name' => 'Solutions',
        'singular_label' => 'Solution',
        'plural_label' => 'Solutions',
        'slug' => 'solutions',
        'is_active' => true,
        'settings' => [
            'meta_boxes' => [
                ['id' => 'modules_box', 'title' => 'Modules', 'context' => 'normal'],
            ],
        ],
    ]);

    $modulesField = $solutionsCpt->metaFields()->create([
        'name' => 'modules',
        'label' => 'Modules',
        'type' => 'repeater',
        'field_group' => 'modules_box',
        'is_active' => true,
        'options' => [
            'repeater_fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Module Title',
                ],
                [
                    'name' => 'related_products',
                    'type' => 'relationship',
                    'label' => 'Related Products (Technology Alliances)',
                    'cardinality' => 'many_to_many',
                    'target_post_type' => 'technology-alliances',
                ],
            ],
        ],
    ]);

    $solutionEntry = CptEntry::create([
        'post_type_id' => $solutionsCpt->id,
        'title' => 'Data & Platform',
        'slug' => 'data-platform',
        'status' => 'published',
        'author_id' => $user->id,
        'meta' => [
            'modules' => [
                [
                    'title' => 'Database Platform',
                    'related_products' => [(string) $couchbase->id],
                ],
            ],
        ],
    ]);

    Livewire::test(EntryForm::class, [
        'postType' => $solutionsCpt,
        'id' => $solutionEntry->id,
    ])
        ->call('openRelationshipModal', $modulesField->id, 0, 'related_products')
        ->assertSet('showRelationshipModal', true)
        ->assertSee('Alibaba Cloud')
        ->assertSee('Couchbase')
        ->assertDontSee($archivedVendor->title)
        ->set('relationshipSearch', 'alibaba')
        ->assertSee('Alibaba Cloud');
});
