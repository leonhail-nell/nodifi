<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class ThemeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->numerify('#####'),
            'name' => $this->faker->name(),
            'slug' => $this->faker->name(),
        ];
    }
}
