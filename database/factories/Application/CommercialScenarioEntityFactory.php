<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Enums\CommercialLending\Product;
use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CommercialScenarioEntity>
 */
class CommercialScenarioEntityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facilities' => null,
            'securities' => null,
        ];
    }

    public function withSecuritiesAndFacilities()
    {
        return $this->state([
            'securities' => [
                new SecurityData(key: 'S1', description: 'Test Security 1'),
                new SecurityData(key: 'S2', description: 'Test Security 2'),
            ],
            'facilities' => [
                new FacilityData(
                    key: 'F1',
                    product: Product::Overdraft,
                    lender: 'ANZ',
                    existingLoan: Money::make(100000),
                    existingRepayment: Money::make(200000),
                    proposedLoan: Money::make(300000),
                    proposedRepayment: Money::make(400000),
                    securedBy: ['S1', 'S2'],
                ),
                new FacilityData(
                    key: 'F2',
                    product: Product::CommercialTermLoan,
                    lender: 'Westpac',
                    existingLoan: Money::make(500000),
                    existingRepayment: Money::make(600000),
                    proposedLoan: Money::make(700000),
                    proposedRepayment: Money::make(800000),
                    securedBy: ['S2'],
                ),
            ],
        ]);
    }
}
