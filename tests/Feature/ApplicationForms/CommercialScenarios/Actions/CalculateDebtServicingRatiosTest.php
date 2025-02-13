<?php

declare(strict_types=1);

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Lending;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CalculateDebtServicingRatios::class);
});

describe('the calculation of debt servicing ratios for the proposed scenario', function () {
    it('calculates the debt servicing ratio for a persisted scenario', function () {
        $application = Application::factory()->withLoan()->create();

        $scenario = CommercialScenario::factory()
            ->for($application)
            ->withEntity()
            ->withEntity()
            ->create();

        $businesses = $scenario->commercialScenarioEntities->map->business;

        // Generate the financial scorecards for the each Business in the scenario
        $businesses->each(
            fn ($business) => Calculator::factory()
                ->financialScorecard()
                ->for($application)
                ->hasAttached($business)
                ->create()
        );

        $scorecards = Calculator::financialScorecards()
            ->forApplication($application)
            ->forBusinesses(...$businesses)
            ->get();

        expect($this->action->__invoke($scenario, $scorecards->map->input))
            ->toBeInstanceOf(DebtServicingRatios::class)
            ->years->toHaveCount(4);
    });

    it('limits the debt servicing ratio calculation to a maximum of four most recent periods', function () {
        $application = Application::factory()->withLoan()->create();

        $scenario = CommercialScenario::factory()
            ->for($application)
            ->withEntity()
            ->create();

        $business = $scenario->commercialScenarioEntities->first()->business;

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($business)
            ->create();

        $periods = collect(['2023', '2024', '2025', '2026', '2027'])->map(function ($year) {
            return new Period(
                year: $year,
                dataType: DataType::Draft,
                numberOfMonths: '12',
                operatingRevenue: Money::make(0),
                costOfGoodsSold: Money::make(0),
                netProfitBeforeTax: Money::make(0),
                taxPaid: Money::make(0),
                interestPaid: Money::make(0),
                depreciationAmount: Money::make(0),
                ownersSalaryAdjustments: Money::make(0),
                dividends: Money::make(0),
                lending: new Lending(
                    currentLoans: Money::make(10000),
                    nonCurrentLoans: Money::make(10000),
                )
            );
        });

        $scorecard->input->periods->toCollection()->push(
            ...$periods,
        );

        expect($this->action->__invoke($scenario, collect([$scorecard->input])))
            ->toBeInstanceOf(DebtServicingRatios::class)
            ->years->toHaveLength(4)
            ->years->first()->year->toBe('2027');
    });

    it('still handles debt servicing ratio calculation if lending is null', function () {
        $application = Application::factory()->withLoan()->create();

        $scenario = CommercialScenario::factory()
            ->for($application)
            ->withEntity()
            ->create();

        $business = $scenario->commercialScenarioEntities->first()->business;

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($business)
            ->create();

        $periods = collect(['2025', '2026', '2027'])->map(function ($year) {
            return new Period(
                year: $year,
                dataType: DataType::Draft,
                numberOfMonths: '12',
                operatingRevenue: Money::make(0),
                costOfGoodsSold: Money::make(0),
                netProfitBeforeTax: Money::make(0),
                taxPaid: Money::make(0),
                interestPaid: Money::make(0),
                depreciationAmount: Money::make(0),
                ownersSalaryAdjustments: Money::make(0),
                dividends: Money::make(0),
                lending: null,
            );
        });

        $scorecard->input->periods->toCollection()->push(
            ...$periods,
        );

        expect($this->action->__invoke($scenario, collect([$scorecard->input])))
            ->toBeInstanceOf(DebtServicingRatios::class)
            ->years->toHaveLength(4);
    });

    it('handles null business name', function () {
        $entity = CommercialScenarioEntity::factory()
            ->for(CommercialScenario::factory()
                ->for(Application::factory())
            )
            ->for(Business::factory()->create([
                'business_legal_name' => null,
                'registered_business_name' => null,
            ]))
            ->create();

        expect(ProposedCommitment::fromCommercialScenarioEntity($entity))->name->toBe('Business '.$entity->business->id);
    });

    it('calculates the correct ratios for a single scorecard', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->create())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();
        $entity->commercialScenarioFacilities()->delete();

        $facility = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::factory()->make([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_amount_financed' => 200_000,
            'proposed_amount_financed' => 400_000,
            'proposed_interest_rate' => 10,
            'proposed_term' => 60,
            'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_annual_repayment' => 24_000,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_annual_repayment' => 40_131.80,
        ]));

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($entity->business)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::from([
                    'businessName' => '',
                    'businessId' => $entity->business->id,
                    'description' => '',
                    'toYear' => '2023',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2022',
                            'dataType' => DataType::Draft->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 1_500_000,
                            'costOfGoodsSold' => 300_000,
                            'netProfitBeforeTax' => 1_100_000,
                            'taxPaid' => 100_000,
                            'interestPaid' => 200_000,
                            'depreciationAmount' => 300_000,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => 400_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => 400_000,
                            'dividends' => 500_000,
                            'balanceSheet' => [
                                'numberOfMonths' => '12',
                                'cash' => 1_000,
                                'accountsReceivable' => 1_000,
                                'inventory' => 1_000,
                                'fixedAssets' => 1_000,
                                'totalAssets' => 100_000,
                                'totalCurrentAssets' => 1_000,
                                'accountsPayable' => 1_000,
                                'totalLiabilities' => 1_000,
                                'totalCurrentLiabilities' => 1_000,
                            ],
                            'lending' => [
                                'currentLoans' => 500_000,
                                'nonCurrentLoans' => 0,
                            ],
                        ],
                    ],
                ]),
            ]);

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios $result */
        $result = $this->action->__invoke($scenario->refresh(), collect([$scorecard->input]));

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period $period */
        $period = $result->years->first();

        expect($period->year)->toBe('2022');

        // Existing debt to EBITDA is:
        // existing amount financed / ebitda
        // which in this case is:
        // $200,000 / $2,000,000
        // which is:
        // 0.1
        expect($period->existingServicingRatio->debtToEbitda)->toBe('0.10');

        // Proposed debt to EBITDA is:
        // proposed amount financed / ebitda
        // which in this case is:
        // $400,000 / $2,000,000
        // which is:
        // 0.2
        expect($period->proposedServicingRatio->debtToEbitda)->toBe('0.20');

        // Existing interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / current interest paid
        // which in this case is:
        // ($2,000,000 - $300,000) / $200,000
        // which is:
        // 8.5
        expect($period->existingServicingRatio->interestCover)->toBe('8.50');

        // Proposed interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / (interest rate percentage of proposed_amount_financed)
        // which in this case is:
        // ($2,000,000 - $300,000) / (10% of $400,000)
        // which is:
        // 42.5
        expect($period->proposedServicingRatio->interestCover)->toBe('42.50');

        // Existing debt cover is:
        // ebitda / existing annual repayment
        // which in this case is:
        // $2,000,000 / $24,000
        // which is:
        // 83.33
        expect($period->existingServicingRatio->debtServiceCover)->toBe('83.33');

        // Proposed debt cover is:
        // ebitda / proposed annual repayments
        // which in this case is:
        // $2,000,000 / $40,131.80
        // which is:
        // 49.84
        expect($period->proposedServicingRatio->debtServiceCover)->toBe('49.84');
    });

    it('calculates the correct ratios for a multiple scorecards', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->create())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();
        $entity->commercialScenarioFacilities()->delete();

        $facility = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::factory()->make([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_amount_financed' => 200_000,
            'proposed_amount_financed' => 400_000,
            'proposed_interest_rate' => 10,
            'proposed_term' => 60,
            'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_annual_repayment' => 24_000,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_annual_repayment' => 40_131.80,
        ]));

        $scorecard1 = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($entity->business)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::from([
                    'businessName' => '',
                    'businessId' => $entity->business->id,
                    'description' => '',
                    'toYear' => '2023',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2022',
                            'dataType' => DataType::Draft->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 1_500_000,
                            'costOfGoodsSold' => 300_000,
                            'netProfitBeforeTax' => 1_100_000,
                            'taxPaid' => 100_000,
                            'interestPaid' => 200_000,
                            'depreciationAmount' => 300_000,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => 400_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => 400_000,
                            'dividends' => 500_000,
                            'balanceSheet' => [
                                'numberOfMonths' => '12',
                                'cash' => 1_000,
                                'accountsReceivable' => 1_000,
                                'inventory' => 1_000,
                                'fixedAssets' => 1_000,
                                'totalAssets' => 100_000,
                                'totalCurrentAssets' => 1_000,
                                'accountsPayable' => 1_000,
                                'totalLiabilities' => 1_000,
                                'totalCurrentLiabilities' => 1_000,
                            ],
                            'lending' => [
                                'currentLoans' => 500_000,
                                'nonCurrentLoans' => 0,
                            ],
                        ],
                    ],
                ]),
            ]);

        $scorecard2 = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($entity->business)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::from([
                    'businessName' => '',
                    'businessId' => $entity->business->id,
                    'description' => '',
                    'toYear' => '2023',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2022',
                            'dataType' => DataType::Draft->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 1_500_000,
                            'costOfGoodsSold' => 300_000,
                            'netProfitBeforeTax' => 1_100_000,
                            'taxPaid' => 100_000,
                            'interestPaid' => 200_000,
                            'depreciationAmount' => 300_000,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => 400_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => 400_000,
                            'dividends' => 500_000,
                            'balanceSheet' => [
                                'numberOfMonths' => '12',
                                'cash' => 1_000,
                                'accountsReceivable' => 1_000,
                                'inventory' => 1_000,
                                'fixedAssets' => 1_000,
                                'totalAssets' => 100_000,
                                'totalCurrentAssets' => 1_000,
                                'accountsPayable' => 1_000,
                                'totalLiabilities' => 1_000,
                                'totalCurrentLiabilities' => 1_000,
                            ],
                            'lending' => [
                                'currentLoans' => 500_000,
                                'nonCurrentLoans' => 0,
                            ],
                        ],
                    ],
                ]),
            ]);

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios $result */
        $result = $this->action->__invoke($scenario->refresh(), collect([
            $scorecard1->input,
            $scorecard2->input,
        ]));

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period $period */
        $period = $result->years->first();

        expect($period->year)->toBe('2022');

        // Existing debt to EBITDA is:
        // existing amount financed / ebitda
        // which in this case is:
        // $200,000 / $4,000,000
        // which is:
        // 0.05
        expect($period->existingServicingRatio->debtToEbitda)->toBe('0.05');

        // Proposed debt to EBITDA is:
        // proposed amount financed / ebitda
        // which in this case is:
        // $400,000 / $4,000,000
        // which is:
        // 0.1
        expect($period->proposedServicingRatio->debtToEbitda)->toBe('0.10');

        // Existing interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / current interest paid
        // which in this case is:
        // ($4,000,000 - $600,000) / $400,000
        // which is:
        // 8.5
        expect($period->existingServicingRatio->interestCover)->toBe('8.50');

        // Proposed interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / (interest rate percentage of proposed_amount_financed)
        // which in this case is:
        // ($4,000,000 - $600,000) / (10% of $400,000)
        // which is:
        // 85.00
        expect($period->proposedServicingRatio->interestCover)->toBe('85.00');

        // Existing debt cover is:
        // ebitda / existing annual repayment
        // which in this case is:
        // $4,000,000 / $24,000
        // which is:
        // 166.67
        expect($period->existingServicingRatio->debtServiceCover)->toBe('166.67');

        // Proposed debt cover is:
        // ebitda / proposed annual repayments
        // which in this case is:
        // $4,000,000 / $40,131.80
        // which is:
        // 99.67
        expect($period->proposedServicingRatio->debtServiceCover)->toBe('99.67');
    });

    it('calculates the correct ratios for multiple facilities', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->create())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();
        $entity->commercialScenarioFacilities()->delete();

        $facility1 = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::factory()->make([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_amount_financed' => 200_000,
            'proposed_amount_financed' => 400_000,
            'proposed_interest_rate' => 10,
            'proposed_term' => 60,
            'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_annual_repayment' => 24_000,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_annual_repayment' => 40_131.80,
        ]));

        $facility2 = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::factory()->make([
            'type' => FacilityType::ExistingToBeUpdated,
            'existing_amount_financed' => 200_000,
            'proposed_amount_financed' => 400_000,
            'proposed_interest_rate' => 10,
            'proposed_term' => 60,
            'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
            'existing_has_manual_repayments_calculation' => true,
            'existing_manual_annual_repayment' => 24_000,
            'proposed_has_manual_repayments_calculation' => true,
            'proposed_manual_annual_repayment' => 40_131.80,
        ]));

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($entity->business)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::from([
                    'businessName' => '',
                    'businessId' => $entity->business->id,
                    'description' => '',
                    'toYear' => '2023',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2022',
                            'dataType' => DataType::Draft->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 1_500_000,
                            'costOfGoodsSold' => 300_000,
                            'netProfitBeforeTax' => 1_100_000,
                            'taxPaid' => 100_000,
                            'interestPaid' => 200_000,
                            'depreciationAmount' => 300_000,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => 400_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => 400_000,
                            'dividends' => 500_000,
                            'balanceSheet' => [
                                'numberOfMonths' => '12',
                                'cash' => 1_000,
                                'accountsReceivable' => 1_000,
                                'inventory' => 1_000,
                                'fixedAssets' => 1_000,
                                'totalAssets' => 100_000,
                                'totalCurrentAssets' => 1_000,
                                'accountsPayable' => 1_000,
                                'totalLiabilities' => 1_000,
                                'totalCurrentLiabilities' => 1_000,
                            ],
                            'lending' => [
                                'currentLoans' => 500_000,
                                'nonCurrentLoans' => 0,
                            ],
                        ],
                    ],
                ]),
            ]);

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios $result */
        $result = $this->action->__invoke($scenario->refresh(), collect([$scorecard->input]));

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period $period */
        $period = $result->years->first();

        expect($period->year)->toBe('2022');

        // Existing debt to EBITDA is:
        // existing amount financed / ebitda
        // which in this case is:
        // $400,000 / $2,000,000
        // which is:
        // 0.2
        expect($period->existingServicingRatio->debtToEbitda)->toBe('0.20');

        // Proposed debt to EBITDA is:
        // proposed amount financed / ebitda
        // which in this case is:
        // $800,000 / $2,000,000
        // which is:
        // 0.4
        expect($period->proposedServicingRatio->debtToEbitda)->toBe('0.40');

        // Existing interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / current interest paid
        // which in this case is:
        // ($2,000,000 - $300,000) / $200,000
        // which is:
        // 8.5
        expect($period->existingServicingRatio->interestCover)->toBe('8.50');

        // Proposed interest cover is:
        // (ebitda - depreciation amount - amortisation amount) / (interest rate percentage of proposed_amount_financed)
        // which in this case is:
        // ($2,000,000 - $300,000) / (10% of $800,000)
        // which is:
        // 21.25
        expect($period->proposedServicingRatio->interestCover)->toBe('21.25');

        // Existing debt cover is:
        // ebitda / existing annual repayment
        // which in this case is:
        // $2,000,000 / $48,000
        // which is:
        // 83.33
        expect($period->existingServicingRatio->debtServiceCover)->toBe('41.67');

        // Proposed debt cover is:
        // ebitda / proposed annual repayments
        // which in this case is:
        // $2,000,000 / $80,263.60
        // which is:
        // 24.92
        expect($period->proposedServicingRatio->debtServiceCover)->toBe('24.92');
    });

    it('shows no decimal for zero value', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->create())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($entity->business)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::from([
                    'businessName' => '',
                    'businessId' => $entity->business->id,
                    'description' => '',
                    'toYear' => '2023',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2022',
                            'dataType' => DataType::Draft->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 0,
                            'costOfGoodsSold' => 0,
                            'netProfitBeforeTax' => 0,
                            'taxPaid' => 0,
                            'interestPaid' => 0,
                            'depreciationAmount' => 0,
                            'incomeExpenseAdjustments' => [],
                            'ownersSalaryAdjustments' => 0,
                            'dividends' => 0,
                            'balanceSheet' => [
                                'numberOfMonths' => '12',
                                'cash' => 0,
                                'accountsReceivable' => 0,
                                'inventory' => 0,
                                'fixedAssets' => 0,
                                'totalAssets' => 0,
                                'totalCurrentAssets' => 0,
                                'accountsPayable' => 0,
                                'totalLiabilities' => 0,
                                'totalCurrentLiabilities' => 0,
                            ],
                            'lending' => [
                                'currentLoans' => 0,
                                'nonCurrentLoans' => 0,
                            ],
                        ],
                    ],
                ]),
            ]);

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios $result */
        $result = $this->action->__invoke($scenario->refresh(), collect([$scorecard->input]));

        /** @var \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period $period */
        $period = $result->years->first();

        expect($period->existingServicingRatio->debtToEbitda)->toBe('0');
        expect($period->proposedServicingRatio->debtToEbitda)->toBe('0');
        expect($period->existingServicingRatio->interestCover)->toBe('0');
        expect($period->proposedServicingRatio->interestCover)->toBe('0');
        expect($period->existingServicingRatio->debtServiceCover)->toBe('0');
        expect($period->proposedServicingRatio->debtServiceCover)->toBe('0');
    });
});
