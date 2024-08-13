<?php

declare(strict_types=1);

use App\Calculators\YearToDateWages\Enums\Frequency;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Calculators\YTDWageCalculator;

uses(YTDWageCalculator::class)
    ->group('Calculators');

it('calculates amount per cycle', function (Frequency $frequency, string $expected) {
    $this->wage->frequency = $frequency;
    expect($this->output->amountPerCycle()->toDecimal())->toBe($expected);
})->with('amountPerCycleProvider');

it('calculates amount per cycle for mid year start date', function (Frequency $frequency, string $expected) {
    $this->wage->frequency = $frequency;
    $this->wage->midYearStartDate = Date::parse('01-08-2023');
    expect($this->output->amountPerCycle()->toDecimal())->toBe($expected);
})->with('amountPerCycleProviderForMidYearStartDate');

it('calculates annualised amount', function (Frequency $frequency, string $expected) {
    $this->wage->frequency = $frequency;
    expect($this->output->annualisedAmount()->toDecimal())->toBe($expected);
})->with('annualisedAmountProvider');

it('calculates annualised amount for mid year start date', function (Frequency $frequency, string $expected) {
    $this->wage->frequency = $frequency;
    $this->wage->midYearStartDate = Date::parse('01-08-2023');
    expect($this->output->annualisedAmount()->toDecimal())->toBe($expected);
})->with('annualisedAmountProviderForMidYearStartDate');

it('calculates ytd amount', function () {
    expect($this->output->ytdMonthly()->toDecimal())->toBe('12037.05');
});

dataset('amountPerCycleProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '2777.78',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '5555.56',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '5555.56',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '10000.00',
    ];
});

dataset('amountPerCycleProviderForMidYearStartDate', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '3571.43',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '7142.86',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '7142.86',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '12500.00',
    ];
});

dataset('annualisedAmountProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '144444.56',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '144444.56',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '133333.44',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '120000.00',
    ];
});

dataset('annualisedAmountProviderForMidYearStartDate', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '185714.36',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '185714.36',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '171428.64',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '150000.00',
    ];
});
