<?php

namespace Database\Factories\Flex;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->slug(),
        ];
    }

    public function invite()
    {
        return $this->state(fn () => [
            'name' => 'invite',
        ]);
    }
}
