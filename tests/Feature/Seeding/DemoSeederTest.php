<?php

namespace Tests\Feature\Seeding;

use App\Models\Categorie;
use App\Models\Categorytype;
use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_only_the_admin_and_the_guest_exist(): void
    {
        $this->assertSame(['admin', 'guest'], User::orderBy('id')->pluck('name')->all());
        $this->assertSame(['guest'], User::where('name', 'guest')->first()->getRoleNames()->all());
    }

    public function test_the_admin_can_log_in_to_the_backend(): void
    {
        $this->assertTrue(Auth::guard('web')->attempt(['name' => 'admin', 'password' => 'super-secret']));
        $this->assertTrue(User::where('name', 'admin')->first()->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_every_map_has_a_demo_location_with_two_images(): void
    {
        $locations = Pdlocation::where('categorie_id', 202)->get();

        $this->assertCount(5, $locations);

        foreach ($locations as $location) {
            $this->assertSame([2048.0, 2048.0], [(float) $location->lon, (float) $location->lat]);
            $this->assertCount(2, Pdgalleryimage::where('pdlocation_id', $location->id)->get());
        }

        foreach (Pdgalleryimage::all() as $image) {
            Storage::disk('public')->assertExists($image->path);
        }
    }

    public function test_only_sites_and_structures_are_imported_besides_the_demo(): void
    {
        $types = Pdlocation::join('categories', 'categories.id', '=', 'pdlocations.categorie_id')
            ->where('categories.id', '!=', 202)
            ->pluck('categories.categorytype_id')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $this->assertSame([3, 4], $types);
    }

    public function test_all_category_types_and_categories_are_seeded(): void
    {
        $this->assertSame(12, Categorytype::count());
        $this->assertSame(187, Categorie::count());
    }

    public function test_seeding_twice_changes_nothing(): void
    {
        $counts = fn () => [User::count(), Pdlocation::count(), Pdgalleryimage::count()];
        $before = $counts();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($before, $counts());
    }
}
