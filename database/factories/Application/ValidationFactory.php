<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class ValidationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'rule_name' => $this->faker->word(),
            'rule_resource' => $this->faker->randomElement(['applications', 'loans', 'addresses']),
            'rule_level' => $this->faker->randomElement(['record', 'field']),
            'status' => '200 OK',
            'passed' => $this->faker->randomElement([0, 1]),
            'message' => $this->faker->sentence(),
        ];
    }
}
