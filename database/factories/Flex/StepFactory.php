<?php

namespace Database\Factories\Flex;

use Illuminate\Database\Eloquent\Factories\Factory;

class StepFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'index' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->name(),
        ];
    }
}
