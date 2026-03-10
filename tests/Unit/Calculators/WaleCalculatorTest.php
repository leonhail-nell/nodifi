<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Data\Lease;
use App\Calculators\WALE\Data\Output;
use App\Calculators\WALE\WaleCalculator;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values', function () {
    $currentLeases = Lease::collect([
        new Lease(
            address: '123 Fake Street',
            lettableArea: '100',
            annualRent: Money::make(100_000),
            remainingTerm: '4.7',
        ),
        new Lease(
            address: '23 Fake Street',
            lettableArea: '200',
            annualRent: Money::make(300_000),
            remainingTerm: '2.25',
        ),
    ], DataCollection::class);

    $calculator = app(WaleCalculator::class);

    $weightedAverageLeaseExpiry = $calculator(new Input(
        name: 'Wale Calculator',
        description: 'Description of Calculator',
        leases: $currentLeases,
    ));

    expect($weightedAverageLeaseExpiry)
        ->toBeInstanceOf(Output::class)
        ->leaseTotals->toHaveCount(2)
        ->leaseTotals->first()->areaPercentage->toBe(33.33)
        ->leaseTotals->first()->annualRentPercentage->toBe(25.0)
        ->leaseTotals->first()->remainingTermMonths->toBe(57.0)
        ->waleTotal->totalYearsByArea->toBe(3.06)
        ->waleTotal->totalYearsByIncome->toBe(2.87);
});

it('handles if the totals sum to zero', function () {
    $currentLeases = Lease::collect([
        new Lease(
            address: '123 Fake Street',
            lettableArea: '0',
            annualRent: Money::make(0),
            remainingTerm: '1.5',
        ),
        new Lease(
            address: '23 Fake Street',
            lettableArea: '0',
            annualRent: Money::make(0),
            remainingTerm: '2.25',
        ),
    ], DataCollection::class);

    $calculator = app(WaleCalculator::class);

    $weightedAverageLeaseExpiry = $calculator(new Input(
        name: 'Wale Calculator',
        description: 'Description of Calculator',
        leases: $currentLeases,
    ));

    expect($weightedAverageLeaseExpiry)
        ->toBeInstanceOf(Output::class)
        ->leaseTotals->toHaveCount(2)
        ->leaseTotals->first()->areaPercentage->toBe(0.0)
        ->leaseTotals->first()->annualRentPercentage->toBe(0.0)
        ->leaseTotals->first()->remainingTermMonths->toBe(18.0)
        ->waleTotal->totalYearsByArea->toBe(0.0)
        ->waleTotal->totalYearsByIncome->toBe(0.0);
});

it('calculates lease totals using nulls', function () {
    $currentLeases = Lease::collect([
        new Lease(
            address: null,
            lettableArea: null,
            annualRent: null,
            remainingTerm: null,
        ),
    ], DataCollection::class);

    $calculator = app(WaleCalculator::class);

    $weightedAverageLeaseExpiry = $calculator(new Input(
        name: 'Wale Calculator',
        description: 'Description of Calculator',
        leases: $currentLeases,
    ));

    expect($weightedAverageLeaseExpiry)
        ->toBeInstanceOf(Output::class)
        ->leaseTotals->toHaveCount(1);
});

it('calculates leases using nulls', function () {
    $currentLeases = Lease::collect([
        new Lease(
            address: null,
            lettableArea: '100',
            annualRent: new Money('100'),
            remainingTerm: '1',
        ),
        new Lease(
            address: null,
            lettableArea: null,
            annualRent: null,
            remainingTerm: null,
        ),
    ], DataCollection::class);

    $calculator = app(WaleCalculator::class);

    $weightedAverageLeaseExpiry = $calculator(new Input(
        name: 'Wale Calculator',
        description: 'Description of Calculator',
        leases: $currentLeases,
    ));

    expect($weightedAverageLeaseExpiry)
        ->toBeInstanceOf(Output::class)
        ->leaseTotals->toHaveCount(2);
});
