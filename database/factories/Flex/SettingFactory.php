<?php

namespace Database\Factories\Flex;

use Illuminate\Database\Eloquent\Factories\Factory;

class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['showLeftSideBarToggleButton', 'showLeftSideBarMinimiseButton']),
            'value' => $this->faker->randomDigit(),
            'context' => $this->faker->randomElement(['component', 'layout', 'space']),
        ];
    }
}
