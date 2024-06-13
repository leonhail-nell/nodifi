<?php

namespace Database\Factories\Application;

use App\SMS\Enums\SmsStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class SmsMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'message' => $this->faker->sentence(),
            'mobile_number' => $this->faker->phoneNumber(),
            'status' => $this->faker->randomElement(SmsStatus::class),
            'delivered_on' => $this->faker->dateTime(),
            'external_id' => $this->faker->uuid(),
        ];
    }
}
