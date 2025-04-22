<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\ScheduledPayment>
 */
class ScheduledPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_id' => Loan::factory(),
            'period' => $this->faker->numberBetween(0, 60),
            'date' => $this->faker->date(),
            'payment_amount' => new Money($this->faker->numberBetween(1000, 2000)),
            'plus_regular_payment' => $this->faker->boolean(),
        ];
    }
}
