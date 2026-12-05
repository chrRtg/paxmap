<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // Runs before RefreshDatabase wipes anything. Protects the development
        // database, e.g. if a cached configuration overrides phpunit.xml.
        $database = $app['config']->get('database.connections.' . $app['config']->get('database.default') . '.database');

        if (! str_ends_with((string) $database, '_test')) {
            throw new RuntimeException("Refusing to run tests against database '{$database}'. Run 'php artisan config:clear'.");
        }

        return $app;
    }

    protected function userWithPermissions(string ...$permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    protected function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate($role, 'web'));

        return $user;
    }

    /**
     * Authenticate API requests as a user of the map frontend. Unlike actingAs()
     * this leaves the default guard alone, as in a real request. SpaAuthTest covers
     * the way from the cookie to the user.
     */
    protected function asApiUser(User $user): static
    {
        $this->app['auth']->forgetGuards();
        $this->app['auth']->guard('spa')->setUser($user);

        return $this;
    }
}
