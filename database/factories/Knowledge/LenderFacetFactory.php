<?php

namespace Database\Factories\Knowledge;

use App\Models\Knowledge\Lender;
use Illuminate\Database\Eloquent\Factories\Factory;

class LenderFacetFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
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
