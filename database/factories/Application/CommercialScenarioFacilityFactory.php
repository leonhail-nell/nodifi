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
            'key' => $this->faker->regexify('[A-Za-z0-9]{8}'),
            'type' => $this->faker->randomElement(FacilityType::cases()),
            'use_of_funds' => $this->faker->sentence(),
            'existing_loan_amount' => $this->faker->randomFloat(2, 0, 10000),
            'existing_loan_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_loan_amount' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_loan_repayment' => $this->faker->randomFloat(2, 0, 10000),

            'existing_lender' => $this->faker->word(),
            'existing_product' => $this->faker->randomElement(Product::cases()),
            'existing_amount_financed' => $this->faker->randomFloat(2, 0, 10000),
            'existing_term' => ($this->faker->randomElement(LoanTerm::cases()))->value,
            'existing_repayment_type' => $this->faker->randomElement(RepaymentType::cases()),
            'existing_interest_rate' => $this->faker->randomFloat(2, 0, 100),
            'existing_interest_rate_buffer' => $this->faker->randomFloat(2, 0, 100),
            'existing_loan_reference' => $this->faker->word(),
            'existing_has_manual_repayments_calculation' => $this->faker->boolean(),
            'existing_manual_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'existing_manual_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'existing_manual_buffered_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'existing_manual_buffered_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),

            'proposed_lender' => $this->faker->word(),
            'proposed_product' => $this->faker->randomElement(Product::cases()),
            'proposed_amount_financed' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_term' => ($this->faker->randomElement(LoanTerm::cases()))->value,
            'proposed_repayment_type' => $this->faker->randomElement(RepaymentType::cases()),
            'proposed_interest_rate' => $this->faker->randomFloat(2, 0, 100),
            'proposed_interest_rate_buffer' => $this->faker->randomFloat(2, 0, 100),
            'proposed_has_manual_repayments_calculation' => $this->faker->boolean(),
            'proposed_manual_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_manual_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_manual_buffered_monthly_repayment' => $this->faker->randomFloat(2, 0, 10000),
            'proposed_manual_buffered_annual_repayment' => $this->faker->randomFloat(2, 0, 10000),
        ];
    }
}
