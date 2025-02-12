<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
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

    public function withFacility(array $attributes = [])
    {
        return $this->afterCreating(function (CommercialScenarioEntity $model) use ($attributes) {
            $model->commercialScenarioFacilities()->save(CommercialScenarioFacility::factory()->make($attributes));
        });
    }

    public function withSecuritiesAndFacilities()
    {
        return $this->afterCreating(function (CommercialScenarioEntity $model) {
            $securities = $model->commercialScenario?->commercialScenarioSecurities()->saveMany([
                CommercialScenarioSecurity::factory()->make([
                    'commercial_scenario_id' => $model->commercial_scenario_id,
                    'business_id' => $model->business_id,
                    'key' => 'S1',
                    'description' => 'Test Security 1',
                ]),
                CommercialScenarioSecurity::factory()->make([
                    'commercial_scenario_id' => $model->commercial_scenario_id,
                    'business_id' => $model->business_id,
                    'key' => 'S2',
                    'description' => 'Test Security 2',
                ]),
            ]);

            $facility1 = $model->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
                'key' => 'F1',
                'type' => FacilityType::New,
                'use_of_funds' => '',

                'existing_loan_amount' => Money::make(100000),
                'existing_loan_repayment' => Money::make(200000),
                'proposed_loan_amount' => Money::make(300000),
                'proposed_loan_repayment' => Money::make(400000),

                'existing_product' => Product::Overdraft,
                'existing_lender' => 'ANZ',
                'proposed_amount_financed' => Money::make(300000),
                'proposed_has_manual_repayments_calculation' => true,
                'proposed_manual_monthly_repayment' => Money::make(400000),
            ]));
            $facility1->commercialScenarioSecurities()->sync(collect($securities)->map->id);

            $facility2 = $model->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
                'key' => 'F2',
                'type' => FacilityType::New,
                'use_of_funds' => '',

                'existing_loan_amount' => Money::make(500000),
                'existing_loan_repayment' => Money::make(600000),
                'proposed_loan_amount' => Money::make(700000),
                'proposed_loan_repayment' => Money::make(800000),

                'existing_product' => Product::CommercialTermLoan,
                'existing_lender' => 'Westpac',
                'proposed_amount_financed' => Money::make(700000),
                'proposed_has_manual_repayments_calculation' => true,
                'proposed_manual_monthly_repayment' => Money::make(800000),
            ]));
            $facility2->commercialScenarioSecurities()->sync([$securities[1]->id]);
        });
    }
}
