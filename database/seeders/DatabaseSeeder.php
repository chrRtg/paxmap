<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Demo data for an own installation: run after `php artisan migrate`.
 *
 *   php artisan db:seed
 *
 * The data comes from database/seeders/data/*.json (exported from the
 * development database). Running it again is safe, existing rows are kept.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            UserSeeder::class,
            ReferenceDataSeeder::class,
            LocationSeeder::class,
            DemoLocationSeeder::class,
        ]);
    }
}
