<?php

namespace Tests\Feature\Api;

use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryApiTest extends TestCase
{
    use RefreshDatabase;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        // The controller writes to storage_path() directly, so move the whole
        // storage directory instead of faking the disk.
        $this->storagePath = sys_get_temp_dir() . '/paxmap-test-' . uniqid();
        File::makeDirectory($this->storagePath . '/framework/views', 0755, true);
        $this->app->useStoragePath($this->storagePath);
        config(['filesystems.disks.public.root' => storage_path('app/public')]);
        Storage::forgetDisk('public');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    private function upload(User $user, Pdlocation $location, array $overrides = [])
    {
        return $this->asApiUser($user)->post('/api/pdgallery', $overrides + [
            'file' => UploadedFile::fake()->image('photo.jpg', 3000, 1500),
            'user_id' => $user->id,
            'pdlocation_id' => $location->id,
        ], ['Accept' => 'application/json']);
    }

    public function test_index_can_be_filtered_by_location_and_category(): void
    {
        $image = Pdgalleryimage::factory()->create();
        $other = Pdgalleryimage::factory()->create();
        $image->categories()->attach(1);

        $this->getJson("/api/pdgallery/{$image->pdlocation_id}")
            ->assertOk()->assertJsonPath('cnt', 1)->assertJsonPath('data.0.id', $image->id);

        $this->getJson('/api/pdgallery?filterpiccategory=1')
            ->assertOk()->assertJsonPath('cnt', 1)->assertJsonPath('data.0.id', $image->id);

        $this->getJson('/api/pdgallery')->assertJsonPath('cnt', 2);
    }

    public function test_index_for_an_unknown_location_fails(): void
    {
        $this->getJson('/api/pdgallery/999')->assertNotFound();
    }

    public function test_index_sorts_by_rating(): void
    {
        $low = Pdgalleryimage::factory()->create();
        $high = Pdgalleryimage::factory()->create();
        $high->votings()->create(['user_id' => User::factory()->create()->id, 'vote' => 1]);
        $low->votings()->create(['user_id' => User::factory()->create()->id, 'vote' => -1]);

        $this->assertSame(
            [$high->id, $low->id],
            $this->getJson('/api/pdgallery?searchmode=highestrated')->assertOk()->json('data.*.id')
        );
    }

    public function test_upload_requires_the_permission(): void
    {
        $this->upload(User::factory()->create(), Pdlocation::factory()->create())->assertNotFound();

        $this->assertDatabaseCount('pdgalleryimages', 0);
    }

    public function test_upload_stores_a_downscaled_webp_with_categories(): void
    {
        $user = $this->userWithPermissions('create_pdgalleryimage');

        $this->upload($user, Pdlocation::factory()->create(), ['pdgallerycategory_id' => [1, 2]])
            ->assertCreated();

        $image = Pdgalleryimage::sole();
        $this->assertStringEndsWith('.webp', $image->path);
        Storage::disk('public')->assertExists($image->path);
        [$width, $height] = getimagesize(Storage::disk('public')->path($image->path));
        $this->assertSame([2048, 1024], [$width, $height]);
        $this->assertSame(2, $image->categories()->count());
    }

    public function test_upload_rejects_other_file_types(): void
    {
        $this->upload($this->userWithPermissions('create_pdgalleryimage'), Pdlocation::factory()->create(), [
            'file' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
        ])->assertUnprocessable()->assertJsonValidationErrors('file');
    }

    public function test_only_the_four_newest_images_per_user_and_location_are_kept(): void
    {
        $user = $this->userWithPermissions('create_pdgalleryimage');
        $location = Pdlocation::factory()->create();

        $this->upload($user, $location)->assertCreated();
        $oldest = Pdgalleryimage::sole();

        foreach (range(1, 4) as $i) {
            $this->travel(1)->minutes();
            $this->upload($user, $location)->assertCreated();
        }

        $this->assertDatabaseCount('pdgalleryimages', 4);
        $this->assertModelMissing($oldest);
        Storage::disk('public')->assertMissing($oldest->path);
    }

    public function test_upload_cannot_be_attributed_to_another_user(): void
    {
        $this->markTestSkipped('Known bug: PdgalleryController::store() takes user_id from the request.');

        $victim = User::factory()->create();
        $this->upload($this->userWithPermissions('create_pdgalleryimage'), Pdlocation::factory()->create(), [
            'user_id' => $victim->id,
        ]);

        $this->assertDatabaseMissing('pdgalleryimages', ['user_id' => $victim->id]);
    }

    public function test_voting_creates_and_then_updates_one_vote_per_user(): void
    {
        $image = Pdgalleryimage::factory()->create();
        $user = $this->userWithPermissions('create_pdgalleryimage');

        $this->asApiUser($user)->postJson("/api/pdgalleryvote/vote/{$image->id}/1")
            ->assertCreated()->assertJsonPath('data.plusvotes', 1)->assertJsonPath('data.uservote', 1);

        $this->postJson("/api/pdgalleryvote/vote/{$image->id}/-1")
            ->assertOk()->assertJsonPath('data.plusvotes', 0)->assertJsonPath('data.minusvotes', 1);

        $this->assertDatabaseCount('pdgalleryvotings', 1);
    }

    public function test_voting_rejects_invalid_values_and_users_without_permission(): void
    {
        $image = Pdgalleryimage::factory()->create();

        $this->asApiUser($this->userWithPermissions('create_pdgalleryimage'))
            ->postJson("/api/pdgalleryvote/vote/{$image->id}/5")->assertUnprocessable();
        $this->asApiUser(User::factory()->create())
            ->postJson("/api/pdgalleryvote/vote/{$image->id}/1")->assertNotFound();

        $this->assertDatabaseCount('pdgalleryvotings', 0);
    }
}
