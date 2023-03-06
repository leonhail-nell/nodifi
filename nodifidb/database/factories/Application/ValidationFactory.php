<?php

namespace Database\Factories\Application;

use App\Nodifi\ValidationEngine\ValidationEngine;
use Illuminate\Database\Eloquent\Factories\Factory;

class ValidationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'rule_name' => $this->faker->word(),
            'rule_resource' => $this->faker->randomElement(['applications', 'loans', 'addresses']),
            'rule_level' => $this->faker->randomElement(['record', 'field']),
            'status' => ValidationEngine::status200(),
            'passed' => $this->faker->randomElement([0, 1]),
            'message' => $this->faker->sentence(),
        ];
    }
}
