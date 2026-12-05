<?php

namespace Tests\Feature\Api;

use App\Models\Categorie;
use App\Models\Map;
use App\Models\Pddiscoveredlocation;
use App\Models\Pdlocation;
use App\Models\Pdserver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocationApiTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'lat' => 100, 'lon' => 200,
            'categorie_id' => Categorie::factory()->create()->id,
            'map_id' => Map::factory()->create()->id,
        ];
    }

    public function test_index_filters_by_map_and_hides_disabled_categories(): void
    {
        $visible = Pdlocation::factory()->create();
        Pdlocation::factory()->create(); // other map
        Pdlocation::factory()->create([
            'map_id' => $visible->map_id,
            'categorie_id' => Categorie::factory()->create(['enabled' => false])->id,
        ]);

        $this->getJson('/api/pdlocations?mapid=' . $visible->map_id)
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.pd_id', $visible->id)
            ->assertJsonPath('0.iamowner', 0);
    }

    public function test_index_marks_own_locations(): void
    {
        $location = Pdlocation::factory()->create();

        $this->asApiUser($location->user)->getJson('/api/pdlocations?l=' . $location->id)
            ->assertOk()->assertJsonPath('0.iamowner', 1);
    }

    public function test_scope_me_returns_own_discovered_and_public_locations(): void
    {
        $user = User::factory()->create();
        $discovered = Pdlocation::factory()->create();
        $public = Pdlocation::factory()->create([
            'categorie_id' => Categorie::factory()->create(['public' => true])->id,
        ]);
        $foreign = Pdlocation::factory()->create();

        Pddiscoveredlocation::create(['location_id' => $discovered->id, 'user_id' => $user->id]);
        foreach ([$public, $foreign] as $location) {
            Pddiscoveredlocation::create(['location_id' => $location->id, 'user_id' => $location->user_id]);
        }

        $ids = $this->asApiUser($user)->getJson('/api/pdlocations?scope=me')->assertOk()->json('*.pd_id');

        $this->assertEqualsCanonicalizing([$discovered->id, $public->id], $ids);
    }

    public function test_create_requires_the_permission(): void
    {
        $this->asApiUser(User::factory()->create())
            ->postJson('/api/pdlocations', $this->payload())
            ->assertNotFound();

        $this->assertDatabaseCount('pdlocations', 0);
    }

    public function test_create_stores_the_location_for_the_authenticated_user(): void
    {
        $user = $this->userWithPermissions('create_pdlocation');

        $this->asApiUser($user)
            ->postJson('/api/pdlocations', $this->payload(['user_id' => 9999, 'clan_id' => 7]))
            ->assertCreated()
            ->assertJsonPath('method', 'created');

        $this->assertDatabaseHas('pdlocations', ['user_id' => $user->id]);
        $this->assertDatabaseHas('pddiscoveredlocations', ['user_id' => $user->id, 'clan_id' => 7]);
    }

    public function test_create_near_an_existing_location_records_a_discovery(): void
    {
        $existing = Pdlocation::factory()->create(['lat' => 100, 'lon' => 200]);
        $user = $this->userWithPermissions('create_pdlocation');

        $this->asApiUser($user)->postJson('/api/pdlocations', [
            'lat' => 102, 'lon' => 202, // distance 2.8, below the limit of 4
            'categorie_id' => $existing->categorie_id, 'map_id' => $existing->map_id,
        ])->assertCreated()->assertJsonPath('method', 'discovered')->assertJsonPath('location.pd_id', $existing->id);

        $this->assertDatabaseCount('pdlocations', 1);
        $this->assertDatabaseHas('pddiscoveredlocations', ['location_id' => $existing->id, 'user_id' => $user->id]);
    }

    public function test_create_further_away_stores_a_new_location(): void
    {
        $existing = Pdlocation::factory()->create(['lat' => 100, 'lon' => 200]);

        $this->asApiUser($this->userWithPermissions('create_pdlocation'))->postJson('/api/pdlocations', [
            'lat' => 105, 'lon' => 200,
            'categorie_id' => $existing->categorie_id, 'map_id' => $existing->map_id,
        ])->assertCreated()->assertJsonPath('method', 'created');

        $this->assertDatabaseCount('pdlocations', 2);
    }

    public function test_owner_can_update_and_delete_a_location(): void
    {
        $location = Pdlocation::factory()->create();
        Pddiscoveredlocation::create(['location_id' => $location->id, 'user_id' => $location->user_id]);

        $this->asApiUser($location->user)
            ->putJson("/api/pdlocations/{$location->id}", ['lat' => 1, 'lon' => 2, 'description' => 'moved'])
            ->assertOk();
        $this->assertDatabaseHas('pdlocations', ['id' => $location->id, 'description' => 'moved']);

        $this->deleteJson("/api/pdlocations/{$location->id}")->assertOk();
        $this->assertDatabaseCount('pdlocations', 0);
        $this->assertDatabaseCount('pddiscoveredlocations', 0);
    }

    public function test_other_users_cannot_update_or_delete_a_location(): void
    {
        $location = Pdlocation::factory()->create();

        $this->asApiUser(User::factory()->create())
            ->putJson("/api/pdlocations/{$location->id}", ['lat' => 1, 'lon' => 2])
            ->assertNotFound();
        $this->deleteJson("/api/pdlocations/{$location->id}")->assertNotFound();

        $this->assertDatabaseHas('pdlocations', ['id' => $location->id, 'lat' => 100]);
    }

    public function test_permissions_allow_changing_foreign_locations(): void
    {
        $location = Pdlocation::factory()->create();
        $moderator = $this->userWithPermissions('update_pdlocation', 'delete_any_pdlocation');

        $this->asApiUser($moderator)
            ->putJson("/api/pdlocations/{$location->id}", ['lat' => 1, 'lon' => 2])
            ->assertOk();
        $this->deleteJson("/api/pdlocations/{$location->id}")->assertOk();

        $this->assertDatabaseCount('pdlocations', 0);
    }

    public function test_the_former_delete_permission_does_not_remove_foreign_locations(): void
    {
        $location = Pdlocation::factory()->create();

        $this->asApiUser($this->userWithPermissions('delete_pdlocation'))
            ->deleteJson("/api/pdlocations/{$location->id}")->assertNotFound();

        $this->assertModelExists($location);
    }

    #[DataProvider('invalidFields')]
    public function test_create_rejects_invalid_input(string $field, mixed $value): void
    {
        $this->asApiUser($this->userWithPermissions('create_pdlocation'))
            ->postJson('/api/pdlocations', $this->payload([$field => $value]))
            ->assertUnprocessable()->assertJsonValidationErrors($field);

        $this->assertDatabaseCount('pdlocations', 0);
    }

    public static function invalidFields(): array
    {
        return [
            'latitude' => ['lat', 'north'],
            'longitude' => ['lon', null],
            'unknown category' => ['categorie_id', 999999],
            'unknown map' => ['map_id', 999999],
            'unknown server' => ['pdserver_id', 999999],
            'long description' => ['description', str_repeat('a', 256)],
            'description as list' => ['description', ['a']],
            'clan' => ['clan_id', 'abc'],
        ];
    }

    public function test_create_accepts_what_the_frontend_sends(): void
    {
        $this->asApiUser($this->userWithPermissions('create_pdlocation'))
            ->postJson('/api/pdlocations', $this->payload([
                'lat' => '100.500', 'lon' => '200.250', 'description' => str_repeat('ä', 255),
                'pdserver_id' => Pdserver::factory()->create()->id, 'clan_id' => '1450437990886146130',
            ]))
            ->assertCreated()->assertJsonPath('location.iamowner', 1);

        $this->assertDatabaseHas('pddiscoveredlocations', ['clan_id' => 1450437990886146130]);
    }

    public function test_create_rejects_a_disabled_category(): void
    {
        $category = Categorie::factory()->create(['enabled' => false]);

        $this->asApiUser($this->userWithPermissions('create_pdlocation'))
            ->postJson('/api/pdlocations', $this->payload(['categorie_id' => $category->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('categorie_id');
    }

    public function test_only_moderators_create_text_locations(): void
    {
        $payload = $this->payload(['categorie_id' => Categorie::factory()->create(['type' => 'text'])->id]);

        $this->asApiUser($this->userWithPermissions('create_pdlocation'))
            ->postJson('/api/pdlocations', $payload)->assertNotFound();
        $this->assertDatabaseCount('pdlocations', 0);

        $this->asApiUser($this->userWithPermissions('create_pdlocation', 'delete_any_pdlocation'))
            ->postJson('/api/pdlocations', $payload)->assertCreated();
    }

    public function test_only_moderators_change_text_locations_even_their_former_creator_cannot(): void
    {
        $location = Pdlocation::factory()->create([
            'categorie_id' => Categorie::factory()->create(['type' => 'text'])->id,
        ]);
        $change = ['lat' => 1, 'lon' => 2, 'description' => 'renamed'];

        $this->asApiUser($location->user)->putJson("/api/pdlocations/{$location->id}", $change)->assertNotFound();
        $this->asApiUser($this->userWithPermissions('update_pdlocation'))
            ->putJson("/api/pdlocations/{$location->id}", $change)->assertNotFound();
        $this->asApiUser($this->userWithPermissions('delete_any_pdlocation'))
            ->putJson("/api/pdlocations/{$location->id}", $change)->assertOk();

        $this->assertSame('renamed', $location->fresh()->description);
    }

    public function test_update_rejects_invalid_input(): void
    {
        $location = Pdlocation::factory()->create();

        $this->asApiUser($location->user)
            ->putJson("/api/pdlocations/{$location->id}", ['lat' => 'x', 'lon' => 2, 'description' => str_repeat('a', 256)])
            ->assertUnprocessable()->assertJsonValidationErrors(['lat', 'description']);
    }

    public function test_only_moderators_learn_who_created_a_location(): void
    {
        $location = Pdlocation::factory()->create();
        $url = '/api/pdlocations?l=' . $location->id;

        $this->getJson($url)->assertOk()->assertJsonMissingPath('0.user_id');
        $this->asApiUser($location->user)->getJson($url)->assertJsonMissingPath('0.user_id');
        $this->putJson("/api/pdlocations/{$location->id}", ['lat' => 1, 'lon' => 2])
            ->assertOk()->assertJsonMissingPath('user_id');
        $this->asApiUser($this->userWithPermissions('delete_any_pdlocation'))
            ->getJson($url)->assertJsonPath('0.user_id', $location->user_id);
    }

    public function test_an_expired_token_does_not_identify_the_user(): void
    {
        $location = Pdlocation::factory()->create();
        $token = $location->user->createToken('old', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/pdlocations?l=' . $location->id)
            ->assertOk()->assertJsonPath('0.iamowner', 0);
    }

    public function test_write_requests_are_rate_limited_per_user(): void
    {
        $this->asApiUser(User::factory()->create());

        foreach (range(1, 30) as $i) {
            $this->deleteJson('/api/pdlocations/999')->assertNotFound();
        }
        $this->deleteJson('/api/pdlocations/999')->assertTooManyRequests();

        $this->asApiUser(User::factory()->create())->deleteJson('/api/pdlocations/999')->assertNotFound();
    }

    public function test_visitors_are_rate_limited(): void
    {
        foreach (range(1, 120) as $i) {
            $this->getJson('/api/pdservers')->assertOk();
        }

        $this->getJson('/api/pdservers')->assertTooManyRequests();
    }
}
