<?php

declare(strict_types=1);

use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\AggregationMethod;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculatorData::class, function () {
    it('determines if a financial scorecard has manual aggregation', function () {
        $scorecard = Calculator::factory()->financialScorecard()->create();

        expect(CalculatorData::from($scorecard))
            ->isAggregable->toBeTrue()
            ->aggregationMethod->toBe(AggregationMethod::Manual);
    });

    it('determines if a financial scorecard has automatic aggregation', function () {
        $scorecard = Calculator::factory()->financialScorecard()
            ->withAggregateChildren()
            ->create();

        expect(CalculatorData::from($scorecard))
            ->isAggregable->toBeTrue()
            ->aggregationMethod->toBe(AggregationMethod::Automatic);
    });

    it('determines other calculators are not aggregable', function () {
        $scorecard = Calculator::factory()->create();

        expect(CalculatorData::from($scorecard))
            ->isAggregable->toBeFalse()
            ->aggregationMethod->toBeNull();
    });

    it('uses loan data for the "for-loan" calculator', function () {
        $application = Application::factory()
            ->withLoan([
                'product_type' => ProductType::ConsumerLoan,
            ])
            ->has(Calculator::factory()->amortisation())
            ->create();

        expect(CalculatorData::fromModel($application->calculators->first()))
            ->input->type->toBe(ProductType::ConsumerLoan);
    });

    it('uses calculator data for the "application quote" amortisation calculators', function () {
        $application = Application::factory()
            ->withLoan([
                'product_type' => ProductType::ConsumerLoan,
            ])
            ->has(ApplicationQuote::factory()->loanCalculator())
            ->create();

        expect(CalculatorData::fromModel($application->calculators->first()))
            ->input->type->toBe(ProductType::ChattelMortgageSSA);
    });
});
