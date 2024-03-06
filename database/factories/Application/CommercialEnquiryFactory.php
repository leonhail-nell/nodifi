<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\CommercialLending\ConductRating;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

class CommercialEnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'initial_requirements' => $this->faker->randomHtml(),
            'customer_background' => $this->faker->randomHtml(),
            'business_strategy' => $this->faker->randomHtml(),
            'number_of_employees' => $this->faker->randomNumber(),
            'tenure_with_primary_bank' => $this->faker->randomNumber(),
            'ato_conduct' => $this->faker->randomElement(ConductRating::class),
            'financial_conduct' => $this->faker->randomElement(ConductRating::class),
        ];
    }

    public function withOtherBank(?string $name = null)
    {
        return $this->state(fn () => [
            'other_bank' => $name ?: $this->faker->company(),
        ]);
    }

    public function withOtherLenders(array|string|null $other = null)
    {
        return $this->state(fn () => [
            'other_lenders' => Arr::wrap($other ?: $this->faker->company()),
        ]);
    }
}
