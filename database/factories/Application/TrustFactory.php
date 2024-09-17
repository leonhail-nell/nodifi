<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\Trust>
 */
class TrustFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'business_legal_name' => $this->faker->name(),
            'abn_number' => '85661663681',
            'acn_number' => $this->faker->randomElement([
                '000000019',
                '000250000',
                '000500005',
                '000750005',
                '001000004',
                '001250004',
                '001500009',
                '001749999',
                '001999999',
                '002249998',
            ]),
            'business_phone_number' => $this->faker->phoneNumber(),
            'registered_business_name' => $this->faker->name(),
            'nature_of_business' => $this->faker->name(),
            'date_registered_abn' => $this->faker->date(),
            'date_registered_gst' => $this->faker->date(),
            'gst_registered' => $this->faker->randomElement(config('values.boolean')),
            'deposit_available' => $this->faker->randomElement(config('values.boolean')),
            'last_tax_return_available' => $this->faker->randomElement(config('values.boolean')),
            'cash_flow_forecast_available' => $this->faker->randomElement(config('values.boolean')),
        ];
    }
}
