<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PdserverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region' => 'EU',
            'name' => fake()->unique()->word(),
        ];
    }
}
