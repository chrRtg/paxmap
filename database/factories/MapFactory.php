<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MapFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->city(),
            'machinename' => fake()->unique()->slug(2),
        ];
    }
}
