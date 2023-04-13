<?php

namespace Database\Factories\Application;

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
            'id' => sprintf('%s-%s', $this->faker->word(), mt_rand(1, 29) + mt_rand(1, 29)),
            'name' => $this->faker->name(),
        ];
    }
}
