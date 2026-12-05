<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PermissionCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_permissions_survive_a_round_trip_through_the_database_cache(): void
    {
        config(['cache.default' => 'database']);
        $registrar = app(PermissionRegistrar::class);
        $registrar->initializeCache();
        $registrar->forgetCachedPermissions();

        $user = $this->userWithPermissions('create_pdlocation');
        $this->assertTrue($user->fresh()->can('create_pdlocation'));
        $this->assertDatabaseCount('cache', 1);

        // Drop what is held in memory, so the next check has to read the cache entry.
        $registrar->clearPermissionsCollection();

        $this->assertTrue($user->fresh()->can('create_pdlocation'));
    }
}
