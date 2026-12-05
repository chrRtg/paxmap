<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_there_is_no_registration_or_password_login(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/register', [
            'name' => 'alice', 'email' => 'alice@example.com',
            'password' => 'secret', 'c_password' => 'secret',
        ])->assertNotFound();
        $this->postJson('/api/login', ['name' => $user->name, 'password' => 'password'])->assertNotFound();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_profile_lists_roles_and_permissions(): void
    {
        $user = $this->userWithPermissions('create_pdlocation');

        $this->asApiUser($user)->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('permissions', ['create_pdlocation'])
            ->assertJsonMissingPath('user.password');
    }

    public function test_logout_revokes_the_token(): void
    {
        $this->asApiUser(User::factory()->create())->getJson('/api/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_protected_routes_reject_clients_without_a_json_accept_header(): void
    {
        $this->get('/api/profile')->assertUnauthorized();
    }

    public function test_protected_routes_require_a_token(): void
    {
        $this->getJson('/api/profile')->assertUnauthorized();
        $this->postJson('/api/pdlocations')->assertUnauthorized();
        $this->putJson('/api/pdlocations/1')->assertUnauthorized();
        $this->deleteJson('/api/pdlocations/1')->assertUnauthorized();
        $this->postJson('/api/pdgallery')->assertUnauthorized();
        $this->postJson('/api/pdgalleryvote/vote/1/1')->assertUnauthorized();
    }
}
