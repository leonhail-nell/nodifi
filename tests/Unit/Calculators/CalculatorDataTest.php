<?php

declare(strict_types=1);

use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\AggregationMethod;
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
});
