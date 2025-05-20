<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\SelfcoLeasing;
use App\Quotes\Institutions\SelfcoLeasing\Calculations;
use App\Quotes\Institutions\SelfcoLeasing\KnockOuts;
use App\Quotes\Models\Rates\SelfcoBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(SelfcoLeasing::class, function () {
    it('correctly match rates', function () {
        test()->travelTo('2025-03-11');

        SelfcoBaseRate::truncate();
        SelfcoBaseRate::create([
            'category' => 'Property Owner',
            'asset_type' => 'Primary and Auto',
            'naf_range' => '$50,001 - $150,000',
            'rate' => 7.99,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/selfco-leasing-quote-3-test-20250331'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-selfco-leasing')
            ->lenders->{'nod-asset-selfco-leasing'}->{'actual-payment'}->{'base-rate'}->toBe(11.49);
    });

    it('correctly assess credit score', function (
        float $naf,
        int $creditScore,
        string $expected,
    ) {
        $selfcoKnockouts = new KnockOuts();
        $selfcoKnockouts->assessCreditScore($creditScore, $naf);
        expect($selfcoKnockouts->summary())->{'creditScore'}->toBe($expected);
    })->with([
        'More than 150k with gt 550' => [165000, 700, 'Pass'],
        'More than 150k with exact 550' => [165000, 550, 'Pass'],
        'More than 150k with lt 550' => [165000, 300, 'Fail'],
        'Less than 150k with gt 500' => [65000, 900, 'Pass'],
        'Less than 150k with exact 500' => [65000, 500, 'Pass'],
        'More than 150k with lt 500' => [65000, 300, 'Fail'],
        'Zero values' => [0, 0, 'Pass'],
    ]);

    it('correctly assess no doc', function (
        string $incomeVerificationMethod,
        bool $propertyOwner,
        string $expected,
    ) {
        $selfcoKnockouts = new KnockOuts();
        $selfcoKnockouts->assessNoDoc($incomeVerificationMethod, $propertyOwner);
        expect($selfcoKnockouts->summary())->{'noDoc'}->toBe($expected);
    })->with([
        'Self Declaration property owner' => ['Self Declaration', true, 'Pass'],
        'Self Declaration non-property owner' => ['Self Declaration', false, 'Fail'],
        'Lite Documentation' => ['Lite Documentation', false, 'Pass'],
        'Full Documentation' => ['Full Documentation', false, 'Pass'],
        'No input' => ['', false, 'Pass'],
    ]);

    it('correctly gets rate add on', function (
        float $actual,
        float $expected,
    ) {
        $selfco = new Calculations(Input::fromArray([]), []);
        expect($selfco->getRateAddOn($actual))->toBe($expected);
    })->with([
        'Actual rate is more than 7' => [8.0, 1.5],
        'Actual rate is more than 6' => [7.0, 1.0],
        'Actual rate is more than 5' => [6.0, 0.5],
        'Actual rate is less than 5' => [3.0, 0.0],
        'Actual rate is zero' => [0.0, 0.0],
    ]);

    it('correctly gets max age eot asset', function (
        string $assetType,
        string $subAssetType,
        int $expected,
    ) {
        $selfco = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]), []);
        expect($selfco->getMaxAgeEotAsset())->toBe($expected);
    })->with([
        'Other Equipment - Solar Equipment' => ['Other Equipment', 'Solar Equipment', 5],
        'Heavy Vehicles - Prime Mover' => ['Heavy Vehicles', 'Prime Mover', 25],
        'Yellow Goods' => ['Yellow Goods', '', 25],
        'Motor Vehicle' => ['Motor Vehicle', '', 15],
        'Heavy Vehicles - Bus' => ['Heavy Vehicles', 'Bus', 15],
        'Other Equipment - Industrial Pant - Lathes,Presses, etc' => ['Other Equipment', 'Industrial Pant - Lathes,Presses, etc', 20],
        'Heavy Vehicles - Bus' => ['Heavy Vehicles', 'Trailer (truck)', 30],
        'No inputs' => ['', '', 0],
    ]);

    it('correctly gets asset category', function (
        string $assetType,
        string $subAssetType,
        int $expected,
    ) {
        $selfco = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]), []);
        expect($selfco->getAssetCategories())->toBe($expected);
    })->with([
        'Primary - Motor Vehicle' => ['Motor Vehicle', '', 1],
        'Primary - Heavy Vehicles' => ['Heavy Vehicles', 'Caravan', 1],
        'Primary - Other Equipment - Medical Equipment' => ['Other Equipment', 'Medical Equipment', 1],
        'Secondary - Other Equipment - Solar Equipment' => ['Other Equipment', 'Solar Equipment', 2],
        'Secondary - Other Equipment - Computer Hardware' => ['Other Equipment', 'Computer Hardware', 2],
        'Tertiary - Other Equipment - Other - Not listed' => ['Other Equipment', 'Other - Not listed', 3],
        'No inputs' => ['', '', 0],
    ]);

    it('correctly gets max term', function (
        string $assetType,
        string $subAssetType,
        string $propertyOwner,
        int $vehicleYear,
        int $expected,
    ) {
        test()->travelTo('2025-05-15');

        $selfco = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($selfco->getMaxTerm())->toBe($expected);
    })->with([
        'Primary asset category with vehicle age lt 11 and a property owner' => ['Motor Vehicle', '', 'Yes', 2020, 84],
        'Primary asset category with vehicle age lt 11 and a non property owner' => ['Motor Vehicle', '', 'No', 2020, 60],
        'Primary asset category with vehicle age gt 11 and a property owner' => ['Motor Vehicle', '', 'Yes', 2010, 60],
        'Secondary asset category' => ['Other Equipment', 'Solar Equipment', 'Yes', 2020, 60],
        'Tertiary asset category' => ['Other Equipment', 'Other - Not listed', 'Yes', 2020, 60],
        'No inputs' => ['', '', '', 0, 60],
    ]);
});
