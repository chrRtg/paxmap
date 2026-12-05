<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categorytype_id' => \App\Models\Categorytype::factory(),
            'name' => fake()->word(),
            'slug' => fake()->unique()->slug(2),
            'enabled' => true,
        ];
    }
}
