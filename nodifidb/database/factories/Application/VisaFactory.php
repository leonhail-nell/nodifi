<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class VisaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'subclass' => $this->faker->name(),
            'name' => $this->faker->name(),
            'home_affairs_url' => $this->faker->slug(),
        ];
    }
}
