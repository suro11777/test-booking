<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuideFactory extends Factory
{

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'experience_years' => fake()->numberBetween(1,60),
            'is_active' => fake()->boolean,
        ];
    }
}
