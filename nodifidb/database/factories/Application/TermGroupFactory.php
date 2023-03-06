<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class TermGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'slug' => $this->faker->slug(),
            'description' => $this->faker->sentence(),
        ];
    }

    public function withoutSource()
    {
        return $this->state(fn () => [
            'slug' => $this->faker->slug(),
            'description' => $this->faker->sentence(),
            'source' => null,
        ]);
    }
}
