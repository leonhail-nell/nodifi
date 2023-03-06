<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id' => sprintf('%s-%s', $this->faker->word(), mt_rand(1, 99) + mt_rand(99, 199)),
            'name' => $this->faker->name(),
        ];
    }
}
