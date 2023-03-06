<?php

namespace Database\Factories\Application;

use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LenderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'slug' => Str::slug($this->faker->sentence(nbWords: 9, variableNbWords: true)),
            'logo' => 'lender-logo-'.$this->faker->name(),
        ];
    }

    public function withLenderSubmissions()
    {
        return $this->afterCreating(function (Lender $lender) {
            $lender->lenderSubmissions()->save(
                LenderSubmission::factory()->make()
            );
        });
    }

    public function withLenderQuoteAlgorithms()
    {
        return $this->afterCreating(function (Lender $lender) {
            $lender->lenderQuoteAlgorithms()->save(
                LenderQuoteAlgorithm::factory()->make()
            );
        });
    }
}
