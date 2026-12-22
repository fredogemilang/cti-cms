<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class CptPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'cpt.view', 'module' => 'cpt', 'action' => 'view', 'description' => 'View custom post types and entries', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 50],
            ['name' => 'cpt.create', 'module' => 'cpt', 'action' => 'create', 'description' => 'Create custom post types', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 50],
            ['name' => 'cpt.edit', 'module' => 'cpt', 'action' => 'edit', 'description' => 'Edit custom post types', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 50],
            ['name' => 'cpt.delete', 'module' => 'cpt', 'action' => 'delete', 'description' => 'Delete custom post types', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 50],
            ['name' => 'cpt.entries.view', 'module' => 'cpt', 'action' => 'entries.view', 'description' => 'View CPT entries', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 51],
            ['name' => 'cpt.entries.create', 'module' => 'cpt', 'action' => 'entries.create', 'description' => 'Create CPT entries', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 51],
            ['name' => 'cpt.entries.edit', 'module' => 'cpt', 'action' => 'entries.edit', 'description' => 'Edit CPT entries', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 51],
            ['name' => 'cpt.entries.delete', 'module' => 'cpt', 'action' => 'entries.delete', 'description' => 'Delete CPT entries', 'source' => 'core', 'icon' => 'dataset', 'sort_order' => 51],
            ['name' => 'taxonomies.view', 'module' => 'taxonomies', 'action' => 'view', 'description' => 'View custom taxonomies', 'source' => 'core', 'icon' => 'category', 'sort_order' => 52],
            ['name' => 'taxonomies.create', 'module' => 'taxonomies', 'action' => 'create', 'description' => 'Create custom taxonomies', 'source' => 'core', 'icon' => 'category', 'sort_order' => 52],
            ['name' => 'taxonomies.edit', 'module' => 'taxonomies', 'action' => 'edit', 'description' => 'Edit custom taxonomies', 'source' => 'core', 'icon' => 'category', 'sort_order' => 52],
            ['name' => 'taxonomies.delete', 'module' => 'taxonomies', 'action' => 'delete', 'description' => 'Delete custom taxonomies', 'source' => 'core', 'icon' => 'category', 'sort_order' => 52],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission['name']], $permission);
        }

        $adminRole = Role::where('slug', 'administrator')->orWhere('name', 'Administrator')->first();
        if ($adminRole) {
            $ids = Permission::whereIn('module', ['cpt', 'taxonomies'])->pluck('id');
            $adminRole->permissions()->syncWithoutDetaching($ids);
        }
    }
}
