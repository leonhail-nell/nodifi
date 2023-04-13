<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class ThemeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id' => time(),
            'name' => $this->faker->name(),
            'slug' => $this->faker->name(),
        ];
    }
}
