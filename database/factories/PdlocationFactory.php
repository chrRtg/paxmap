<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PdlocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lat' => 100,
            'lon' => 200,
            'user_id' => \App\Models\User::factory(),
            'categorie_id' => \App\Models\Categorie::factory(),
            'map_id' => \App\Models\Map::factory(),
        ];
    }
}
