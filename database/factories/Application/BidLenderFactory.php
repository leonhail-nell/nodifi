<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Illuminate\Database\Eloquent\Factories\Factory;

class BidLenderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'bid_id' => Bid::factory(),
            'lender_type' => 'Primary',
            'lender_name' => $this->faker->randomElement(['Plenti', 'Macquarie', 'Pepper', 'Westpac']),
            'lender_logo_class' => 'lender-logo-plenti',
            'loan_term' => $this->faker->randomElement([12, 24, 36, 48, 60, 72, 84]),
            'balloon_amount' => $this->faker->numberBetween(600, 900),
            'rate_range_from' => 5.45,
            'rate_range_to' => 7.45,
            'payment_range_from' => 604.16,
            'payment_range_to' => 633.3200000000001,
            'required_loan_amount' => 30000.0,
            'loan_fees_amount' => 1149.0,
            'total_loan_amount' => 31149.0,
            'total_cost_range_from' => 36249.81,
            'total_cost_range_to' => 37999.33,
            'brokerage_commission_from' => 0.0,
            'brokerage_commission_to' => 1478.34,
            'origination_fee' => 650.0,
            'establishment_fee' => 499.0,
            'risk_fee' => 499.0,
            'ppsr_fee' => 0.0,
            'monthly_account_fee' => 9.9,
            'payment_terms' => 'In Arrears',
            'base_rate' => 9.5,
            'customer_rate' => 9.5,
            'brokerage_commission' => 7890.0,
            'total_commission' => 3479.0,
            'monthly_payment' => 6579.0,
        ];
    }

    public function plenti()
    {
        return $this->state(fn () => [
            'lender_name' => 'Plenti',
        ]);
    }

    public function macquarie()
    {
        return $this->state(fn () => [
            'lender_name' => 'Macquarie',
            'lender_logo_class' => 'lender-logo-macquarie',
        ]);
    }

    public function alternative()
    {
        return $this->state(fn () => [
            'lender_type' => 'Alternative',
        ]);
    }

    public function withApplication()
    {
        return $this->afterMaking(fn () => [
            'bid_id' => Bid::factory()->make([
                'application_id' => Application::factory(),
            ]),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (BidLender $bidLender) {
            foreach (array_keys($bidLender->getAttributes()) as $attribute) {
                $bidLender->setAttribute($attribute, null);
            }
        });
    }
}
