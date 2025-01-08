<?php

namespace Database\Factories\Application;

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Enums\LoanTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CommercialScenarioFacility>
 */
class CommercialScenarioFacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(FacilityType::cases()),
            'lender' => $this->faker->word(),
            'product' => $this->faker->randomElement(Product::cases()),
            'existing_loan_amount' => $this->faker->randomFloat(2, 0, 10000),
            'existing_loan_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_loan_amount' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_loan_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'amount_required' => $this->faker->randomFloat(2, 0, 10000),
            'term' => $this->faker->randomElement(LoanTerm::cases()),
            'repayment_type' => $this->faker->randomElement(RepaymentType::cases()),
            'interest_rate' => $this->faker->randomFloat(2, 0, 100),
            'interest_rate_buffer' => $this->faker->randomFloat(2, 0, 100),
            'loan_reference' => $this->faker->word(),
            'use_of_funds' => $this->faker->sentence(),
            'has_manual_repayments_calculation' => $this->faker->boolean(),
            'manual_actual_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'manual_actual_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'manual_buffered_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'manual_buffered_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),
        ];
    }
}
