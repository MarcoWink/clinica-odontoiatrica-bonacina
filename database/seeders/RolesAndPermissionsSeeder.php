<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create basic permissions for the dental clinic system
        $permissions = [
            // System administration - full access to everything
            'admin.all',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create only Admin role with full access
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo('admin.all');

        $this->command->info('Simplified role system created: Admin role with full access!');
    }
}