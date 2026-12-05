<?php

namespace Tests\Feature\Api;

use App\Models\Categorie;
use App\Models\Pdserver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferenceDataApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_contain_only_enabled_ones(): void
    {
        $enabled = Categorie::factory()->create();
        Categorie::factory()->create(['enabled' => false]);

        $this->getJson('/api/categories')
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.cat_id', $enabled->id);
    }

    public function test_servers_are_ordered_by_position(): void
    {
        $second = Pdserver::factory()->create();
        $first = Pdserver::factory()->create();
        $second->forceFill(['position' => 2])->save();
        $first->forceFill(['position' => 1])->save();

        $this->assertSame([$first->id, $second->id], $this->getJson('/api/pdservers')->assertOk()->json('*.id'));
    }

    public function test_the_initial_migration_provides_the_gallery_categories(): void
    {
        $this->assertSame(
            ['architecture', 'clan', 'combat', 'nature', 'gathering', 'other'],
            $this->getJson('/api/pdgallery_categories')->assertOk()->json('*.slug')
        );
    }
}
