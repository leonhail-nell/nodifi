<?php

namespace Database\Factories\Flex;

use Illuminate\Database\Eloquent\Factories\Factory;

class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['showLeftSideBarToggleButton', 'showLeftSideBarMinimiseButton']),
            'value' => $this->faker->randomDigit(),
            'context' => $this->faker->randomElement(['component', 'layout', 'space']),
        ];
    }
}
