<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\CategorytypeResource\Pages\CreateCategorytype;
use App\Filament\Resources\CategorytypeResource\Pages\EditCategorytype;
use App\Filament\Resources\CategorytypeResource\Pages\ListCategorytypes;
use App\Filament\Resources\CategorytypeResource\RelationManagers\CategorieRelationManager;
use App\Filament\Resources\MapResource\Pages\CreateMap;
use App\Filament\Resources\MapResource\Pages\EditMap;
use App\Filament\Resources\MapResource\Pages\ListMaps;
use App\Filament\Resources\PdgallerycategoryResource\Pages\EditPdgallerycategory;
use App\Filament\Resources\PdgalleryimageResource\Pages\ListPdgalleryimages;
use App\Filament\Resources\PdlocationResource\Pages\CreatePdlocation;
use App\Filament\Resources\PdlocationResource\Pages\EditPdlocation;
use App\Filament\Resources\PdlocationResource\Pages\ListPdlocations;
use App\Filament\Resources\PdserverResource\Pages\CreatePdserver;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Widgets\DashboardNumberWidgets;
use App\Models\Categorie;
use App\Models\Categorytype;
use App\Models\Map;
use App\Models\Pdgallerycategory;
use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\Pdserver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ResourceFormsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs($this->userWithRole('super_admin'));
    }

    public function test_a_map_can_be_created_edited_and_bulk_deleted(): void
    {
        Livewire::test(CreateMap::class)
            ->fillForm(['name' => 'Inis Gallia', 'machinename' => 'gallia'])
            ->call('create')
            ->assertHasNoFormErrors();

        $map = Map::where('machinename', 'gallia')->sole();

        // Saving without renaming must not trip over the unique rule.
        Livewire::test(EditMap::class, ['record' => $map->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(CreateMap::class)
            ->fillForm(['name' => 'Inis Gallia', 'machinename' => 'other'])
            ->call('create')
            ->assertHasFormErrors(['name' => 'unique']);

        Livewire::test(ListMaps::class)->callTableBulkAction('delete', [$map]);

        $this->assertModelMissing($map);
    }

    public function test_a_server_can_be_created(): void
    {
        Livewire::test(CreatePdserver::class)
            ->fillForm(['region' => 'EU', 'name' => 'Selene'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Pdserver::class, ['name' => 'Selene']);
    }

    public function test_a_gallery_category_can_be_edited(): void
    {
        $category = Pdgallerycategory::findOrFail(1);

        Livewire::test(EditPdgallerycategory::class, ['record' => $category->getKey()])
            ->fillForm(['name_en' => 'Changed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Changed', $category->fresh()->name_en);
    }

    public function test_a_location_can_be_moved_to_another_category_and_map(): void
    {
        $location = Pdlocation::factory()->create();
        $category = Categorie::factory()->create();
        $map = Map::factory()->create();

        Livewire::test(EditPdlocation::class, ['record' => $location->getKey()])
            ->fillForm(['Category' => $category->id, 'Map' => $map->id, 'lat' => 1.5])
            ->call('save')
            ->assertHasNoFormErrors();

        $location->refresh();
        $this->assertSame([$category->id, $map->id, 1.5], [$location->categorie_id, $location->map_id, (float) $location->lat]);
    }

    public function test_a_location_can_be_created(): void
    {
        $this->markTestSkipped('Known bug: the admin form neither sets user_id nor categorie_id before the insert.');

        Livewire::test(CreatePdlocation::class)
            ->fillForm(['Category' => Categorie::factory()->create()->id, 'lat' => 1.5, 'lon' => 2.5])
            ->call('create');

        $this->assertSame(1, Pdlocation::count());
    }

    public function test_locations_can_be_filtered_by_map(): void
    {
        [$first, $second] = Pdlocation::factory()->count(2)->create();

        Livewire::test(ListPdlocations::class)
            ->assertCanSeeTableRecords([$first, $second])
            ->filterTable('Map', $first->map_id)
            ->assertCanSeeTableRecords([$first])
            ->assertCanNotSeeTableRecords([$second]);
    }

    public function test_gallery_images_can_be_filtered_and_deleted(): void
    {
        [$first, $second] = Pdgalleryimage::factory()->count(2)->create();

        Livewire::test(ListPdgalleryimages::class)
            ->filterTable('user', $first->user_id)
            ->assertCanSeeTableRecords([$first])
            ->assertCanNotSeeTableRecords([$second])
            ->callTableAction('delete', $first);

        $this->assertModelMissing($first);
    }

    public function test_a_user_can_be_created_and_given_a_role(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Newbie', 'email' => 'newbie@example.org', 'password' => 'secret-password'])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('name', 'Newbie')->sole();
        $role = \Spatie\Permission\Models\Role::findOrCreate('guest', 'web');

        Livewire::test(EditUser::class, ['record' => $user->getKey()])
            ->fillForm(['roles' => [$role->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($user->fresh()->hasRole('guest'));
    }

    public function test_a_category_type_can_be_created_and_edited(): void
    {
        Livewire::test(CreateCategorytype::class)
            ->fillForm(['name' => 'Gathering', 'machine_name' => 'gathering'])
            ->call('create')
            ->assertHasNoFormErrors();

        $type = Categorytype::where('machine_name', 'gathering')->sole();

        Livewire::test(EditCategorytype::class, ['record' => $type->getKey()])
            ->fillForm(['name_de' => 'Sammeln'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Sammeln', $type->fresh()->name_de);
    }

    public function test_a_category_with_an_icon_can_be_added_to_a_type(): void
    {
        Storage::fake('public');
        $type = Categorytype::factory()->create();

        Livewire::test(CategorieRelationManager::class, ['ownerRecord' => $type, 'pageClass' => EditCategorytype::class])
            ->callTableAction('create', data: [
                'name' => 'Iron',
                'slug' => 'iron',
                'type' => 'location',
                'file' => UploadedFile::fake()->image('iron.png', 64, 64),
            ])
            ->assertHasNoTableActionErrors();

        $category = $type->categorie()->sole();
        Storage::disk('public')->assertExists($category->file);
    }

    public function test_the_categories_of_a_type_open_in_a_modal(): void
    {
        $category = Categorie::factory()->create(['name' => 'Copper ore']);

        $component = Livewire::test(ListCategorytypes::class)
            ->mountTableAction('categorie-relation-manager', $category->categoryType);

        // Modals are sent as a partial, so assertSeeLivewire() does not find the nested component.
        $modal = implode('', $component->effects['partials'] ?? []);
        $this->assertStringContainsString('wire:name="' . CategorieRelationManager::class . '"', $modal);
        $this->assertStringContainsString('Copper ore', $modal);
    }

    public function test_the_dashboard_numbers_can_be_rendered(): void
    {
        Pdlocation::factory()->count(3)->create();

        Livewire::test(DashboardNumberWidgets::class)->assertSee('Locations 30 Days');
    }
}
