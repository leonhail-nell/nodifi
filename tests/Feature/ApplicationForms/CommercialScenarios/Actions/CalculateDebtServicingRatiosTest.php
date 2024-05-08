<?php

declare(strict_types=1);

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\Calculators\FinancialScorecards\Data\Lending;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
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
                totalIncomeExpenseAdjustments: Money::make(0),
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
            ->years->last()->year->toBe('2027');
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
                totalIncomeExpenseAdjustments: Money::make(0),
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
});
