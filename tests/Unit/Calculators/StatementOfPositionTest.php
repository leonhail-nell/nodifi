<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Data\AssetLiability;
use App\Calculators\StatementsOfPosition\Data\AssetLiabilityValue;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values', function () {
    $property = AssetLiability::collection([
        [
            'asset' => new AssetLiabilityValue(
                description: 'Owner Occupied Home',
                amount: Money::make(1_000_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(500_000),
                description: 'Owner Occupied Home'
            ),
        ], [
            'asset' => new AssetLiabilityValue(
                description: 'Additional Apartment',
                amount: Money::make(100_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
    ]);

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(new Input(
        description: 'Description of Calculator',
        cash: AssetLiability::collection([]),
        property: $property,
        business: AssetLiability::collection([]),
        investment: AssetLiability::collection([]),
        vehicle: AssetLiability::collection([]),
        other: AssetLiability::collection([]),
    ));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(1_100_000))
        ->liabilitiesAmount->toEqual(Money::make(500_000))
        ->property->assetTotal->toEqual(Money::make(1_100_000))
        ->property->liabilityTotal->toEqual(Money::make(500_000))
        ->netPosition->toEqual(Money::make(600_000));
});

it('calculates correct values even if contains empty data rows', function () {
    $property = AssetLiability::collection([
        [
            'asset' => new AssetLiabilityValue(
                description: 'Owner Occupied Home',
                amount: Money::make(1_000_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(500_000),
                description: 'Owner Occupied Home'
            ),
        ], [
            'asset' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
        [
            'asset' => new AssetLiabilityValue(
                amount: Money::make(200_000),
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
        [
            'asset' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(100_000),
                description: null
            ),
        ],
    ]);

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(new Input(
        description: 'Description of Calculator',
        cash: AssetLiability::collection([]),
        property: $property,
        business: AssetLiability::collection([]),
        investment: AssetLiability::collection([]),
        vehicle: AssetLiability::collection([]),
        other: AssetLiability::collection([]),
    ));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(1_200_000))
        ->liabilitiesAmount->toEqual(Money::make(600_000))
        ->property->assetTotal->toEqual(Money::make(1_200_000))
        ->property->liabilityTotal->toEqual(Money::make(600_000))
        ->netPosition->toEqual(Money::make(600_000));
});
