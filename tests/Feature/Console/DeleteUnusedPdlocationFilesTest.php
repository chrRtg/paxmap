<?php

namespace Tests\Feature\Console;

use App\Models\Categorie;
use App\Models\Pdgalleryimage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeleteUnusedPdlocationFilesTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_removes_unreferenced_icons_and_keeps_used_ones(): void
    {
        $disk = Storage::fake('public');
        $disk->put('.gitignore', 'x');
        $disk->put('used.png', 'x');
        $disk->put('orphan.png', 'x');
        Categorie::factory()->create(['file' => 'used.png']);

        $this->artisan('paxmap:delete-pdlocation-orphans')->assertSuccessful();

        $disk->assertExists('.gitignore');
        $disk->assertExists('used.png');
        $disk->assertMissing('orphan.png');
    }

    public function test_it_only_touches_icons(): void
    {
        $disk = Storage::fake('public');
        $image = Pdgalleryimage::factory()->create();
        $disk->put($image->path, 'x');
        $disk->put('gallery/0126/without-record.webp', 'x');

        $this->artisan('paxmap:delete-pdlocation-orphans')->assertSuccessful();

        $disk->assertExists($image->path);
        $disk->assertExists('gallery/0126/without-record.webp');
    }
}
