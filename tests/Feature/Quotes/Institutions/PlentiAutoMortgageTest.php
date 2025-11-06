<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\PlentiAutoMortgage;
use App\Quotes\Institutions\PlentiAutoMortgage\Calculations;
use App\Quotes\Institutions\PlentiAutoMortgage\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(PlentiAutoMortgage::class, function () {
    it('correctly gets caravan non asset backed rate add on', function (
        string $assetType,
        string $subAssetType,
        string $propertyOwner,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Caravan (non asset backed)'}->toBe($expected);
    })->with([
        'Camper Trailer' => ['Leisure Goods', 'Camper Trailer', 'No', .75],
        'Caravan' => ['Leisure Goods', 'Caravan', 'No', .75],
        'Motorhome' => ['Leisure Goods', 'Motorhome', 'No', .75],
        'Caravan with property owner' => ['Leisure Goods', 'Caravan', 'Yes', 0.0],
        'Motorbike' => ['Leisure Goods', 'Motorbike - Road Registered', 'No', 0.0],
        'Motor Vehicle' => ['Motor Vehicle', '', 'Yes', 0.0],
        'No inputs' => ['', '', '', 0.0],
    ]);

    it('correctly gets motorbike rate add on', function (
        string $assetType,
        string $subAssetType,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Motorbike'}->toBe($expected);
    })->with([
        'Motorbike' => ['Leisure Goods', 'Motorbike - Road Registered', 1.0],
        'Camper Trailer' => ['Leisure Goods', 'Camper Trailer', 0.0],
        'Caravan' => ['Leisure Goods', 'Caravan', 0.0],
        'Motorhome' => ['Leisure Goods', 'Motorhome', 0.0],
        'Motor Vehicle' => ['Motor Vehicle', '', 0.0],
        'No inputs' => ['', '', 0.0],
    ]);

    it('correctly gets electric vehicle discount rate add on', function (
        string $electricVehicle,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Electric Vehicle Discount'}->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -.5],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);

    it('correctly assesses employment', function (
        ?string $employmentType,
        ?int $termCurrentEmployment,
        string $expected,
    ) {
        $calc = new Calculations(Input::fromArray([
            'employment_type' => $employmentType,
            'term_current_employment' => $termCurrentEmployment,
        ]));
        $knockouts = new KnockOuts();
        $knockouts->assessEmployment($calc->getEmploymentRequirements());

        expect($knockouts->summary())->{'employment'}->toBe($expected);
    })->with([
        'Full time with 2 years employment' => ['Full Time', 2, 'Pass'],
        'Part time with 3 years employment' => ['Part Time', 3, 'Pass'],
        'Casual with 6 years employment' => ['Casual', 6, 'Pass'],
        'Self Employed with 12 years employment' => ['Self Employed - Company', 12, 'Pass'],
        'Full time with 1 year employment' => ['Full Time', 1, 'Fail'],
        'Zero input' => ['Full Time', 0, 'Pass'],
        'Empty input' => [null, null, 'Pass'],
        'Negative input' => ['Full Time', -34, 'Pass'],
        'Extremely large input' => ['Full Time', 9999999, 'Pass'],
        'Missing field' => [null, 6, 'Pass'],
    ]);

    it('correctly calculates the max allowable lend for Dealer over 140% LVR', function (
        ?string $vendorType,
        ?int $creditScoreRange,
        ?float $retailValue,
        ?float $naf,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
            'credit_score_range' => $creditScoreRange,
            'retail_value' => $retailValue,
            'amount_required' => $naf,
            'asset_type' => 'Motor Vehicle',
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Valid equities' => ['Dealer', 700, 18_000, 35_000, 50_000],
        'Invalid equities' => ['Dealer', 700, 500, 35_000, 150_000],
        'Empty inputs' => [null, null, null, null, 150_000],
        'Zero input values' => ['Dealer', 0, 0, 0, 150_000],
        'Negative input values' => ['Dealer', -700, -18_000, -35_000, 150_000],
        'Extremely large input values' => ['Dealer', 700, 900_000_000, 999_999_999, 150_000],
        'Missing fields' => ['Dealer', null, 18_000, 35_000, 50_000],
    ]);

    it('correctly calculates the max allowable lend for Private Sale over 130% LVR', function (
        ?string $vendorType,
        ?float $retailValue,
        ?float $naf,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
            'retail_value' => $retailValue,
            'amount_required' => $naf,
            'asset_type' => 'Motor Vehicle',
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Valid equities' => ['Private Sale', 25_500, 35_000, 50_000],
        'Invalid equities' => ['Dealer', 500, 35_000, 150_000],
        'Empty inputs' => [null, null, null, 150_000],
        'Zero input values' => ['Private Sale', 0, 0, 100_000],
        'Negative input values' => ['Private Sale', -25_500, -35_000, 100_000],
        'Extremely large input values' => ['Private Sale', 900_000_000, 999_999_999, 100_000],
        'Missing fields' => [null, 25_500, 35_000, 150_000],
    ]);

    it('correctly calculates the max allowable lend for Credit score under 600 and LVR over 115%', function (
        ?int $creditScoreRange,
        ?float $retailValue,
        ?float $naf,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'credit_score_range' => $creditScoreRange,
            'retail_value' => $retailValue,
            'amount_required' => $naf,
            'asset_type' => 'Leisure Goods',
            'sub_asset_type' => 'Motorbike - Road Registered',
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Valid equities' => [550, 29_500, 35_000, 20_000],
        'Invalid equities' => [700, 500, 35_000, 50_000],
        'Empty inputs' => [null, null, null, 50_000],
        'Zero input values' => [0, 0, 0, 50_000],
        'Negative input values' => [-550, -29_500, -35_000, 50_000],
        'Extremely large input values' => [550, 900_000_000, 999_999_999, 40_000],
        'Missing fields' => [null, 29_500, 35_000, 50_000],
    ]);

    it('correctly calculates the max allowable lend for Tier 3', function (
        ?int $creditScoreRange,
        ?float $retailValue,
        ?float $naf,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'credit_score_range' => $creditScoreRange,
            'retail_value' => $retailValue,
            'amount_required' => $naf,
            'asset_type' => 'Motor Vehicle',
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Valid equities' => [550, 29_500, 35_000, 40_000],
        'Invalid equities' => [700, 500, 35_000, 150_000],
        'Empty inputs' => [null, null, null, 150_000],
        'Zero input values' => [0, 0, 0, 150_000],
        'Negative input values' => [-550, -29_500, -35_000, 150_000],
        'Extremely large input values' => [550, 900_000_000, 999_999_999, 40_000],
        'Missing fields' => [null, 29_500, 35_000, 150_000],
    ]);

    it('correctly calculates the max allowable lend for Private Sale', function (
        ?string $vendorType,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
            'asset_type' => 'Motor Vehicle',
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Valid equities' => ['Private Sale', 100_000],
        'Invalid equities' => ['Dealer', 150_000],
        'Missing fields' => [null, 150_000],
    ]);

    it('correctly calculates the max allowable lend for Residential Status', function (
        ?string $residentialStatus,
        ?string $propertyOwner,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'property_owner' => $propertyOwner,
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Property owner' => ['Mortgage - Owner Occupied', 'Yes', 150_000],
        'Non Property owner' => ['Renter - Agent', 'No', 100_000],
        'Living with others' => ['Boarder', 'No', 30_000],
        'Missing fields' => [null, 'Yes', 150_000],
    ]);

    it('correctly calculates the max allowable lend for Asset Type', function (
        ?string $assetType,
        ?string $subAssetType,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => 'Yes',
        ]));

        expect($plentiAutoMortgage->getMaxAllowableLend())->toBe($expected);
    })->with([
        'Motor Vehicle' => ['Motor Vehicle', '', 150_000],
        'Leisure Goods' => ['Leisure Goods', 'Camper Trailer', 110_000],
        'Motorbike' => ['Leisure Goods', 'Motorbike - Road Registered', 50_000],
        'Missing fields' => [null, 'Caravan', 110_000],
    ]);
});
