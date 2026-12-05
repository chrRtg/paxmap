<?php

namespace Tests\Feature;

use App\Filament\Resources\PdlocationResource\Pages\EditPdlocation;
use App\Filament\Resources\PdlocationResource\Pages\ListPdlocations;
use App\Models\Pddiscoveredlocation;
use App\Models\Pdgallerycategory;
use App\Models\Pdgalleryimage;
use App\Models\Pdgalleryvoting;
use App\Models\Pdlocation;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class LocationDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function locationWithImage(?User $owner = null): array
    {
        $location = Pdlocation::factory()->create($owner ? ['user_id' => $owner->id] : []);
        $image = Pdgalleryimage::factory()->create(['pdlocation_id' => $location->id]);
        $image->categories()->attach(Pdgallerycategory::query()->value('id'));
        Pdgalleryvoting::create(['pdgalleryimage_id' => $image->id, 'user_id' => User::factory()->create()->id, 'vote' => 1]);
        Pddiscoveredlocation::forceCreate(['location_id' => $location->id, 'user_id' => $location->user_id]);
        Storage::disk('public')->put($image->path, 'x');

        return [$location, $image];
    }

    private function assertRemovedCompletely(Pdlocation $location, Pdgalleryimage $image): void
    {
        $this->assertModelMissing($location);
        $this->assertModelMissing($image);
        $this->assertDatabaseMissing('pdgalleryvotings', ['pdgalleryimage_id' => $image->id]);
        $this->assertDatabaseMissing('pdgallerycategory_pdgalleryimage', ['pdgalleryimage_id' => $image->id]);
        $this->assertDatabaseMissing('pddiscoveredlocations', ['location_id' => $location->id]);
        Storage::disk('public')->assertMissing($image->path);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_deleting_a_location_through_the_api_removes_its_images(): void
    {
        $owner = User::factory()->create();
        [$location, $image] = $this->locationWithImage($owner);
        [$otherLocation, $otherImage] = $this->locationWithImage();

        $this->asApiUser($owner)->deleteJson("/api/pdlocations/{$location->id}")->assertOk();

        $this->assertRemovedCompletely($location, $image);
        $this->assertModelExists($otherLocation);
        $this->assertModelExists($otherImage);
        Storage::disk('public')->assertExists($otherImage->path);
    }

    public function test_deleting_a_location_in_the_backend_removes_its_images(): void
    {
        $this->actingAs($this->userWithRole('super_admin'));
        [$single, $singleImage] = $this->locationWithImage();
        [$bulk, $bulkImage] = $this->locationWithImage();

        Livewire::test(EditPdlocation::class, ['record' => $single->getKey()])->callAction(DeleteAction::class);
        Livewire::test(ListPdlocations::class)->callTableBulkAction('delete', [$bulk]);

        $this->assertRemovedCompletely($single, $singleImage);
        $this->assertRemovedCompletely($bulk, $bulkImage);
    }

    public function test_nothing_is_lost_if_the_deletion_fails(): void
    {
        [$location, $image] = $this->locationWithImage();
        Pdlocation::deleted(fn () => throw new RuntimeException('boom'));

        try {
            $location->delete();
            $this->fail('expected exception');
        } catch (RuntimeException) {
        }

        $this->assertDatabaseHas('pdlocations', ['id' => $location->id]);
        $this->assertModelExists($image);
        $this->assertSame(1, DB::table('pdgalleryvotings')->where('pdgalleryimage_id', $image->id)->count());
        Storage::disk('public')->assertExists($image->path);
    }
}
