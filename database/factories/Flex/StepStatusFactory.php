<?php

namespace Database\Factories\Flex;

use Illuminate\Database\Eloquent\Factories\Factory;

class StepStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'value' => $this->faker->randomElement(['valid', 'dirty', 'pristine']),
        ];
    }
}
