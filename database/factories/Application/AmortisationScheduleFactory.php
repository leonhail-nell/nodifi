<?php

namespace Database\Factories\Application;

use App\Models\Application\Calculator;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\AmortisationSchedule>
 */
class AmortisationScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calculator_id' => Calculator::factory()->amortisation(),
            'payment_date' => Date::today(),
            'period' => $this->faker->numberBetween(1, 12),
            'principal' => $principal = $this->faker->randomFloat(2, 700, 1_700),
            'interest' => $interest = $this->faker->randomFloat(2, 60, 200),
            'remaining_principal' => $this->faker->randomFloat(2, 54_000, 70_000),
            'running_balance' => $this->faker->randomFloat(2, 55_000, 74_000),
            'amount' => bcadd((string) $principal, (string) $interest, 2),
        ];
    }

    public function withAdditionalPayment(float $amount, bool $plusRegularPayment = false): static
    {
        return $this->state([
            'additional_payment_amount' => $amount,
            'additional_payment_includes_regular' => $plusRegularPayment,
        ]);
    }
}
