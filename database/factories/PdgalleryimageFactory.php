<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PdgalleryimageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'filename' => fake()->uuid() . '.webp',
            'path' => fn (array $a) => 'gallery/test/' . $a['filename'],
            'user_id' => \App\Models\User::factory(),
            'pdlocation_id' => \App\Models\Pdlocation::factory(),
        ];
    }
}
