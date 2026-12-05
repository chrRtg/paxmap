<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategorytypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'machine_name' => fake()->unique()->slug(2),
        ];
    }
}
