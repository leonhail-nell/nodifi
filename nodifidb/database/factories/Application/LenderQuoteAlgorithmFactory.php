<?php

namespace Database\Factories\Application;

use App\Models\Application\Lender;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LenderQuoteAlgorithmFactory extends Factory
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
            'slug' => sprintf('nod-asset-%s', Str::slug($this->faker->sentence(nbWords: 6, variableNbWords: true))),
        ];
    }
}
