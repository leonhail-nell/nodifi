<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'id' => sprintf('%s-%s', $this->faker->word(), mt_rand(100000, 999999)),
            'name' => $this->faker->name(),
        ];
    }
}
