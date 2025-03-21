<?php

namespace Database\Factories\Application;

use App\Enums\LenderFeature;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LenderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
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

    public function withCommercialLenderFeature()
    {
        return $this->state(fn () => [
            'features' => $this->faker->randomElement([
                LenderFeature::CommercialLending,
            ]),
        ]);
    }

    public function onPanel()
    {
        return $this->state(fn () => [
            'on_panel' => true,
        ]);
    }

    public function offPanel()
    {
        return $this->state(fn () => [
            'on_panel' => false,
        ]);
    }
}
