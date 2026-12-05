<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_a_user_and_returns_a_token(): void
    {
        $this->postJson('/api/register', [
            'name' => 'alice', 'email' => 'alice@example.com',
            'password' => 'secret', 'c_password' => 'secret',
        ])->assertOk()->assertJsonStructure(['data' => ['token', 'name']]);

        $this->assertDatabaseHas('users', ['name' => 'alice']);
    }

    public function test_register_rejects_an_existing_name_or_email(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/register', [
            'name' => $user->name, 'email' => 'other@example.com',
            'password' => 'secret', 'c_password' => 'secret',
        ])->assertNotFound()->assertJson(['success' => false]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_register_requires_matching_passwords(): void
    {
        $this->postJson('/api/register', [
            'name' => 'alice', 'email' => 'alice@example.com',
            'password' => 'secret', 'c_password' => 'different',
        ])->assertNotFound()->assertJson(['success' => false]);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_with_name_and_password_returns_a_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['name' => $user->name, 'password' => 'password'])
            ->assertOk()->assertJsonStructure(['data' => ['token']]);
    }

    public function test_login_with_a_wrong_password_fails(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['name' => $user->name, 'password' => 'wrong'])
            ->assertNotFound()->assertJson(['success' => false]);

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
