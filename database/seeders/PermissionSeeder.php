<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Permissions with the names the API checks (create_pdlocation, ...) and the
 * three roles every installation needs:
 *
 * - super_admin: everything (granted by Gate::before, no assignments needed)
 * - panel_user:  may open the admin panel
 * - guest:       what a user gets after the first Discord login
 */
class PermissionSeeder extends Seeder
{
    use SeederData;

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->data('permissions') as $permission) {
            Permission::findOrCreate($permission['name'], $permission['guard_name']);
        }

        Role::findOrCreate('super_admin', 'web');

        foreach ($this->data('role_permissions') as $role => $permissions) {
            Role::findOrCreate($role, 'web')->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
