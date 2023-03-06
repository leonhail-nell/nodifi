<?php

namespace Database\Factories\Central;

use App\Models\Central\Lender;
use Illuminate\Database\Eloquent\Factories\Factory;

class LenderFacetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'lender_id' => Lender::factory(),
            'name' => $this->faker->word(),
            'type' => $this->faker->slug(),
            'label' => $this->faker->sentence(),
            'summary' => $this->faker->paragraph(),
        ];
    }
}
