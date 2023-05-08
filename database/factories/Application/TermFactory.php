<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class TermFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'slug' => $this->faker->slug(),
            'description' => $this->faker->sentence(),
            'content' => $this->faker->sentence(),
        ];
    }
}
