<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Data\Asset;
use App\Calculators\StatementsOfPosition\Data\AssetCategory;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Data\Liability;
use App\Calculators\StatementsOfPosition\Data\LiabilityCategory;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values', function () {
    $assets = Asset::collection([
        new Asset(
            category: AssetCategory::Property,
            description: 'Owner Occupied Home',
            amount: Money::make(1_000_000),
        ),
        new Asset(
            category: AssetCategory::CashInBank,
            description: 'Fat Stacks',
            amount: Money::make(100_000),
        ),
    ]);

    $liabilities = Liability::collection([
        new Liability(
            category: LiabilityCategory::Mortgages,
            amount: Money::make(500_000),
            description: 'Owner Occupied Home'
        ),
    ]);

    $calculator = app(StatementOfPosition::class);

    $statmentOfPosition = $calculator(new Input(
        description: 'Description of Calculator',
        assets: $assets,
        liabilities: $liabilities
    ));

    expect($statmentOfPosition)
        ->assetTotals->toHaveCount(2)
        ->liabilityTotals->toHaveCount(1)
        ->assetsAmount->toEqual(Money::make(1_100_000))
        ->liabilitiesAmount->toEqual(Money::make(500_000))
        ->netPosition->toEqual(Money::make(600_000));
});
