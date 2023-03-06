<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FieldFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
            'active' => 1,
            'resource' => $this->faker->name(),
            'name' => $this->faker->name(),
            'label' => $this->faker->name(),
        ];
    }
}
