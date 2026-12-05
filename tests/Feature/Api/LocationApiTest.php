<?php

namespace Tests\Feature\Api;

use App\Models\Categorie;
use App\Models\Map;
use App\Models\Pddiscoveredlocation;
use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $moderator = $this->userWithPermissions('update_pdlocation', 'delete_pdlocation');

        $this->asApiUser($moderator)
            ->putJson("/api/pdlocations/{$location->id}", ['lat' => 1, 'lon' => 2])
            ->assertOk();
        $this->deleteJson("/api/pdlocations/{$location->id}")->assertOk();

        $this->assertDatabaseCount('pdlocations', 0);
    }
}
