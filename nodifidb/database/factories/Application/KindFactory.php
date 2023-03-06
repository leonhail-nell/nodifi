<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KindFactory extends Factory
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
            'name' => $this->faker->name(),
            'parent_kind_id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
            'resource' => $this->faker->randomElement(['Address', 'Asset', 'Business', 'Purchase']),
            'deactivated_at' => $this->faker->dateTime(),
        ];
    }
}
