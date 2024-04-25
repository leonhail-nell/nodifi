<?php

namespace Database\Factories\Application;

use App\Models\Application\Calculator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\FinancialAnalysis>
 */
class FinancialAnalysisFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calculator_id' => Calculator::factory(),
            'profitability_charts' => null,
            'profitability_comments' => $this->faker->sentence(),
            'cash_flow_charts' => null,
            'cash_flow_comments' => $this->faker->sentence(),
            'funding_and_servicing_charts' => null,
            'funding_and_servicing_comments' => $this->faker->sentence(),
            'business_value' => $this->faker->sentence(),
            'industry_analysis' => $this->faker->sentence(),
            'observations' => $this->faker->sentence(),
            'earnings_multiple' => [
                [
                    'year' => '2021',
                    'ebitdao_multiplier' => '5.0',
                ],
            ],
        ];
    }
}
