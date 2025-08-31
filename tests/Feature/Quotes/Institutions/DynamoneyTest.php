<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Dynamoney;
use App\Quotes\Institutions\Dynamoney\Calculations;
use App\Quotes\Institutions\Dynamoney\KnockOuts;
use App\Quotes\Models\Rates\DynamoneyBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Dynamoney::class, function () {
    it('correctly include a non property owner in the rate loadings', function (
        string $propertyOwner,
        float $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]));
        expect($dynamoney->getRateLoadingsTable())->{'Non-property owner'}->toBe($expected);
    })->with([
        'Non property owner' => ['No', 1.25],
        'A property owner' => ['Yes', 0.0],
        'No inputs' => ['', 1.25],
    ]);

    it('correctly assess full doc knockouts', function (
        string $businessIncomeVerificationMethod,
        int $creditScore,
        float $depositPercentage,
        string $assessment,
    ) {
        $dynamoneyKnockout = new KnockOuts();

        $dynamoneyKnockout->assessFullDoc($businessIncomeVerificationMethod, $creditScore, $depositPercentage);

        expect($dynamoneyKnockout->summary())->{'fullDoc'}->toBe($assessment);
    })->with([
        'Full Documentation with credit score' => ['Full Documentation', 450, 1.0, 'Pass'],
        'Full Documentation with high credit score' => ['Full Documentation', 650, 1.0, 'Pass'],
        'Full Documentation with low deposit percentage' => ['Full Documentation', 450, 0.10, 'Fail'],
        'Self Documentation' => ['Self Documentation', 450, 0.10, 'Pass'],
        'Lite Documentation' => ['Lite Documentation', 450, 0.10, 'Pass'],
        'No inputs' => ['', 0, 0.0, 'Pass'],
    ]);

    it('correctly gets rate chart selection', function (
        ?string $assetType,
        ?string $subAssetType,
        ?string $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));
        expect($dynamoney->getRateChartSelection()?->value)->toBe($expected);
    })->with([
        'Tier 1' => ['Motor Vehicle', '', 'Tier 1'],
        'Tier 2' => ['Heavy Vehicles', 'Camper Trailer', 'Tier 2'],
        'Tier 3' => ['Other Equipment', 'Solar Equipment', 'Tier 3'],
        'Tier 4' => ['Other Equipment', 'Computer Hardware', 'Tier 4'],
        'No inputs' => ['', '', null],
        'Missing Fields' => [null, null, null],
    ]);

    it('correctly gets the lender rate in the brokerage loading', function () {
        DynamoneyBaseRate::query()->delete();
        DynamoneyBaseRate::create([
            'category' => 'Tier 2',
            'term' => 'Used (3+)Years',
            'rate' => '7.79',
        ]);

        $dynamoney = new Calculations(Input::fromArray($this->fixture('quotes/payloads/dynamoney-input-test-20250716')));
        expect($dynamoney->getBrokerageLoading('lender_rate'))
            ->toBe(9.04);
    });

    it('correctly include tier 1 and tier 2 rate loadings', function (
        ?string $assetType,
        ?string $subAssetType,
        ?int $vehicleYear,
        float $expected,
    ) {
        test()->travelTo('2025-08-20');

        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'vehicle_year' => $vehicleYear,
        ]));
        expect($dynamoney->getRateLoadingsTable())->{'Tier 1 and 2 Age Loadings'}->toBe($expected);
    })->with([
        'Tier 1 and Tier 2 under 10 vehicle age' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', 2015, 0.0],
        'Tier 1 and Tier 2 under 15 vehicle age' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', 2013, 1.75],
        'Tier 1 and Tier 2 over 15 vehicle age' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', 2005, 3.0],
        'Negative Inputs' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', -2005, 3.0],
        'Empty Inputs' => ['', '', 2005, 0.0],
        'Missing Fields' => [null, null, null, 0.0],
    ]);

    it('correctly gets maximum term based on vehicle age', function (
        ?string $assetType,
        ?string $subAssetType,
        ?int $vehicleYear,
        int $expected,
    ) {
        test()->travelTo('2025-08-20');

        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'vehicle_year' => $vehicleYear,
        ]));
        expect($dynamoney->getMaxTerm()->value)->toBe($expected);
    })->with([
        '84 maximum loan term' => ['Motor Vehicle', '', 2024, 84],
        '72 maximum loan term' => ['Motor Vehicle', '', 2016, 72],
        '60 maximum loan term' => ['Motor Vehicle', '', 2005, 60],
        'Non Motor Vehicle Asset Type' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', 2005, 60],
        'Negative Inputs' => ['Motor Vehicle', '', -2005, 60],
        'Empty Inputs' => ['Motor Vehicle', '', 2005, 60],
        'Missing Fields' => [null, null, null, 60],
    ]);

    it('correctly gets maximum age at end of term', function (
        ?string $assetType,
        ?string $subAssetType,
        int $expected,
    ) {
        test()->travelTo('2025-08-20');

        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));
        expect($dynamoney->getMaxAgeAtEndOfTerm())->toBe($expected);
    })->with([
        'Leisure Good' => ['Leisure Goods', 'Caravan', 15],
        'Heavy Vehicles' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', 25],
        'Yellow Goods and Agriculture Machinery' => ['Yellow Goods', '', 20],
        'Solar Equipment' => ['Other Equipment', 'Solar Equipment', 7],
        'Empty Inputs' => ['Motor Vehicle', '', 15],
        'Missing Fields' => [null, null, 0],
    ]);

    it('correctly gets maximum naf', function (
        ?string $assetType,
        ?string $subAssetType,
        ?string $propertyOwner,
        float $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ]));
        expect($dynamoney->getMaxNafFullDoc())->toBe($expected);
    })->with([
        'Tier 1 - property owner' => ['Motor Vehicle', '', 'Yes', 1_000_000.0],
        'Non Tier 1 - property owner' => ['Other Equipment', 'Computer Hardware', 'Yes', 500_000.0],
        'Non property owner' => ['Motor Vehicle', '', 'No', 250_000.0],
        'No inputs' => ['', '', 'No', 250_000.0],
        'Missing Fields' => [null, null, null, 250_000.0],
    ]);
});
