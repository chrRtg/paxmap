<?php

namespace Database\Seeders;

use App\Models\Pdserver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PdserverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pdserver::create([
            'region' => 'EU Central',
            'name' => 'Artemis - RP'
        ]);
        Pdserver::create([
            'region' => 'EU Central',
            'name' => 'Bran'
        ]);
        Pdserver::create([
            'region' => 'EU Central',
            'name' => 'Mimir'
        ]);
        Pdserver::create([
            'region' => 'US East',
            'name' => 'Apollo'
        ]);
        Pdserver::create([
            'region' => 'US East',
            'name' => 'Nyx - RP'
        ]);
        Pdserver::create([
            'region' => 'US East',
            'name' => 'Sif'
        ]);
        Pdserver::create([
            'region' => 'AP Southeast',
            'name' => 'Nuadu'
        ]);
        // Pdserver::create([
        //     'region' => '-',
        //     'name' => 'all servers'
        // ]);
    }
}
