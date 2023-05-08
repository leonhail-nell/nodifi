<?php

namespace Database\Factories\Flex;

use App\Models\Flex\Flow;
use Illuminate\Database\Eloquent\Factories\Factory;

class FlowStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'flow_id' => Flow::factory(),
            'current_step' => $this->faker->randomDigit(),
        ];
    }
}
