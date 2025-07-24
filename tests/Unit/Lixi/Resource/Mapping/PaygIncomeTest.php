<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(Income::class, function () {
    it('correctly maps income', function () {
        $income = new Income($this->fixture('payg-income'));

        Assert::assertArraySubset([
            'kind_id' => '12-28',
            'additional_notes' => 'PAYG Employment',
            'bonus_monthly_net' => 208.00,
            'commission_monthly_net' => 416.00,
            'income_period' => null,
            'overtime_pay_monthly_net' => 2166.00,
            'work_allowance_net_monthly' => 166.00,
            'gross_annual_income' => 26000.00,
        ], $income->toNodifi());
    });

    it('correctly maps net income when present', function (
        float $netSalaryAmount,
        FrequencyShort $netSalaryFrequency,
        string $incomePeriod,
        float $netIncome,
        float $netMonthlyAmount,
    ) {
        $income = new Income([
            '@NetSalaryAmount' => $netSalaryAmount,
            '@NetSalaryFrequency' => $netSalaryFrequency,
        ]);

        expect($income->toNodifi())->toMatchArray([
            'income_period' => $incomePeriod,
            'net_standard_pay' => $netIncome,
            'net_monthly_amount' => $netMonthlyAmount,
        ]);
    })->with([
        'Weekly' => [100, FrequencyShort::weekly(), 'Weekly', 100, 433.33],
        'Fortnightly' => [100, FrequencyShort::fortnightly(), 'Fortnightly', 100, 216.67],
        'Monthly' => [100, FrequencyShort::monthly(), 'Monthly', 100, 100],
        'Annually' => [100, FrequencyShort::yearly(), 'Annual', 100, 8.33],
    ]);
});

it('correctly maps net income without frequency', function () {
    $income = new Income([
        '@NetSalaryAmount' => 100,
        '@NetSalaryFrequency' => null,
    ]);

    expect($income->toNodifi())->toMatchArray([
        'income_period' => 'Monthly',
        'net_standard_pay' => 100,
        'net_monthly_amount' => 100,
    ]);
});

it('correctly maps net income without data', function () {
    $income = new Income([
        '@NetSalaryAmount' => null,
        '@NetSalaryFrequency' => null,
    ]);

    expect($income->toNodifi())->toMatchArray([
        'income_period' => null,
        'net_standard_pay' => null,
        'net_monthly_amount' => null,
    ]);
});
