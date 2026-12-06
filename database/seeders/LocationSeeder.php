<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Locations of the category types 3 (Structures) and 4 (Sites / Dungeons),
 * about 2,500 in total. Locations of all other types are left out on purpose.
 * All of them belong to the admin user.
 */
class LocationSeeder extends Seeder
{
    use SeederData;

    public function run(): void
    {
        $adminId = User::where('name', 'admin')->value('id');

        // each row: [id, lon, lat, categorie_id, description, pdserver_id, map_id]
        $rows = array_map(fn (array $r) => [
            'id' => $r[0],
            'lon' => $r[1],
            'lat' => $r[2],
            'user_id' => $adminId,
            'categorie_id' => $r[3],
            'description' => $r[4],
            'pdserver_id' => $r[5],
            'map_id' => $r[6],
        ], $this->data('pdlocations'));

        $this->insertRows('pdlocations', $rows);
    }
}
