<?php

namespace Database\Seeders;

use App\Models\Map;
use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * One demo location in the middle of every map (category "Radiant Hart", 202)
 * with two demo images each. The images are generated, see
 * database/seeders/demo/, and copied to storage/app/public/gallery/demo/.
 */
class DemoLocationSeeder extends Seeder
{
    private const CATEGORY_ID = 202;

    // the maps are 4096 x 4096 units, see MAP_SIZE in the frontend
    private const CENTER = 2048;

    public function run(): void
    {
        $adminId = User::where('name', 'admin')->value('id');

        foreach (Map::orderBy('id')->get() as $map) {
            $location = Pdlocation::updateOrCreate(
                [
                    'map_id' => $map->id,
                    'categorie_id' => self::CATEGORY_ID,
                    'user_id' => $adminId,
                ],
                [
                    'lon' => self::CENTER,
                    'lat' => self::CENTER,
                    'description' => "Demo location on {$map->name}. Click the marker, then \"Show more images\".",
                ],
            );

            foreach ([1, 2] as $number) {
                $this->addImage($location, $map->machinename, $number, $adminId);
            }
        }
    }

    private function addImage(Pdlocation $location, string $machinename, int $number, int $userId): void
    {
        $source = database_path("seeders/demo/{$machinename}-{$number}.webp");

        if (! is_file($source)) {
            $this->command?->warn("Demo image missing: {$source}");

            return;
        }

        $filename = "demo-{$machinename}-{$number}.webp";
        $path = "gallery/demo/{$filename}";

        Storage::disk('public')->put($path, file_get_contents($source));

        Pdgalleryimage::updateOrCreate(
            ['pdlocation_id' => $location->id, 'path' => $path],
            [
                'filename' => $filename,
                'user_id' => $userId,
                'description' => "Demo image {$number}",
            ],
        );
    }
}
