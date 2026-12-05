<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionCleanupTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require database_path('migrations/2026_12_05_110000_clean_up_permission_names.php'))->up();
    }

    public function test_rights_granted_under_a_hyphenated_name_move_to_the_underscore_name(): void
    {
        $role = Role::findOrCreate('Keeper', 'web');
        $role->givePermissionTo(
            Permission::findOrCreate('force-delete-any_pdlocation', 'web'),
            Permission::findOrCreate('force-delete_map', 'web'),
            Permission::findOrCreate('force_delete_map', 'web'),
        );
        $user = $this->userWithPermissions('restore-any_categorie');
        Permission::findOrCreate('delete-any_user', 'web');

        $this->migrate();

        $this->assertEqualsCanonicalizing(
            ['force_delete_any_pdlocation', 'force_delete_map'],
            $role->fresh()->permissions()->pluck('name')->all()
        );
        $this->assertSame(['restore_any_categorie'], $user->fresh()->getDirectPermissions()->pluck('name')->all());
        $this->assertSame(0, Permission::where('name', 'like', '%-%')->count());
    }

    public function test_only_unused_permissions_of_the_removed_api_guard_are_deleted(): void
    {
        $unused = Permission::create(['name' => 'view_pdlocation_unused', 'guard_name' => 'api']);
        $used = Permission::create(['name' => 'view_pdlocation_used', 'guard_name' => 'api']);
        Role::create(['name' => 'Api', 'guard_name' => 'api'])->givePermissionTo($used);

        $this->migrate();

        $this->assertModelMissing($unused);
        $this->assertModelExists($used);
    }

    public function test_every_name_checked_by_a_policy_exists_and_nothing_is_granted(): void
    {
        Permission::query()->delete();

        $this->migrate();
        $this->migrate();

        $checked = [];
        foreach (glob(app_path('Policies/*Policy.php')) as $policy) {
            preg_match_all("/checkPermissionTo\('([^']+)'\)/", file_get_contents($policy), $matches);
            $checked = array_merge($checked, $matches[1]);
        }

        $this->assertEqualsCanonicalizing(array_unique($checked), Permission::where('guard_name', 'web')->pluck('name')->all());
        $this->assertDatabaseCount('role_has_permissions', 0);
    }
}
