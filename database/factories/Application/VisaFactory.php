<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class VisaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->numerify('####'),
            'subclass' => $this->faker->name(),
            'name' => $this->faker->name(),
            'home_affairs_url' => $this->faker->slug(),
        ];
    }
}
