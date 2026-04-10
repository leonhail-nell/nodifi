<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Nodifi\Money\Money;
use Tests\TestCase;

uses(TestCase::class);

describe('isBlank', function () {
    it('returns true for a blank period', function () {
        expect(Period::blank()->isBlank())->toBeTrue();
    });

    it('returns false when any money field is non-zero', function (string $field, int $value) {
        $period = new Period(
            year: '2024',
            dataType: DataType::Draft,
            numberOfMonths: '12',
            operatingRevenue: Money::make($field === 'operatingRevenue' ? $value : 0),
            costOfGoodsSold: Money::make($field === 'costOfGoodsSold' ? $value : 0),
            netProfitBeforeTax: Money::make($field === 'netProfitBeforeTax' ? $value : 0),
            taxPaid: Money::make($field === 'taxPaid' ? $value : 0),
            interestPaid: Money::make($field === 'interestPaid' ? $value : 0),
            depreciationAmount: Money::make($field === 'depreciationAmount' ? $value : 0),
            ownersSalaryAdjustments: Money::make($field === 'ownersSalaryAdjustments' ? $value : 0),
            dividends: Money::make($field === 'dividends' ? $value : 0),
        );

        expect($period->isBlank())->toBeFalse();
    })->with([
        'operatingRevenue' => ['operatingRevenue', 100_000],
        'costOfGoodsSold' => ['costOfGoodsSold', 50_000],
        'netProfitBeforeTax' => ['netProfitBeforeTax', 25_000],
        'taxPaid' => ['taxPaid', 10_000],
        'interestPaid' => ['interestPaid', 5_000],
        'depreciationAmount' => ['depreciationAmount', 1_000],
        'ownersSalaryAdjustments' => ['ownersSalaryAdjustments', -50_000],
        'dividends' => ['dividends', 10_000],
    ]);
});
