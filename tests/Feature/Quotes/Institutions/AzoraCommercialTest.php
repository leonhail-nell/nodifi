<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\AzoraCommercial\Calculations;
use App\Quotes\Institutions\AzoraCommercial\Definitions;
use App\Quotes\Institutions\AzoraCommercial\Enums\AssetType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ProductType;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-05-09');
});

describe(Calculations::class, function () {
    it('correctly gets the product type', function (
        ?string $gst,
        ProductType $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'gst_registered_term' => $gst,
        ]));

        expect($azora->getProductType())->toBe($expected);
    })->with([
        'GST Registered over 2 years ago' => ['2021-06-10', ProductType::Streamline],
        'GST Registered less than 2 years ago' => ['2024-08-01', ProductType::Accelerate],
        'No GST registration date' => [null, ProductType::Accelerate],
    ]);

    it('correctly gets rate loading add ons', function (
        string $vendorType,
        string $subAssetType,
        int $gstRegisteredTerm,
        string $propertyOwner,
        int $year,
        float $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
            'sub_asset_type' => $subAssetType,
            'vehicle_year' => $year,
            'gst_registered_term' => $gstRegisteredTerm,
            'property_owner' => $propertyOwner,
            'vehicle_year' => $year,
        ]));

        expect($azora->getRateLoadings())->toBe($expected);
    })->with([
        'Non-Dealer vendor type' => ['Private Sale', '', 0, 'Yes', 0, 1.0],
        'Dealer vendor type' => ['Dealer', '', 0, 'Yes', 0, 0.0],
        'Trailer Trucks with gt 20 years age' => ['Dealer', 'Trailer (truck)', 3, 'Yes', 2001, -0.5],
        'Trailer Trucks with gt 20 years age non property owner' => ['Dealer', 'Trailer (truck)', 3, 'No', 2001, -1.0],
        'Trailer Trucks with no gt' => ['Dealer', 'Trailer (truck)', 0, 'Yes', 2023, 0.0],
        'No inputs' => ['', '', 0, '', 0, 1.0],
    ]);

    it('correctly gets the asset type', function (
        string $assetType,
        string $subAssetType,
        AssetType $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($azora->getAssetType())->toBe($expected);
    })->with([
        'Motor Vehicles' => ['Motor Vehicle', '', AssetType::MotorVehicles],
        'A Assets - Agricultural Machinery' => ['Agricultural Machinery', '', AssetType::AAssets],
        'A Assets - Rigid Truck (> 4.5t)' => ['Heavy Vehicles', 'Rigid Truck (> 4.5t)', AssetType::AAssets],
        'B Assets - Industrial Plant - Lathes, Presses, etc' => ['Other Equipment', 'Industrial Plant - Lathes, Presses, etc', AssetType::BAssets],
        'No inputs' => ['', '', AssetType::Unacceptable],
    ]);

    it('correctly gets the maximum term', function (
        float $gst,
        string $assetType,
        string $subAssetType,
        float $amountRequired,
        ?string $vehicleYear,
        int $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'gst_registered_term' => $gst,
            'amount_required' => $amountRequired,
            'asset_type' => $assetType,
            'vehicle_year' => $vehicleYear,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($azora->getMaxTerm())->toBe($expected);
    })->with([
        '0 gst' => [0.0, 'Heavy Vehicles', 'Trailer (truck)', 50000, '2018', 0],
        'Happy inputs' => [4.0, 'Heavy Vehicles', 'Trailer (truck)', 50000, '2018', 60],
        'Happy inputs for Non Trailer Truck' => [4.0, 'Heavy Vehicles', 'Prime Mover', 53000, '2009', 60],
        'Negative inputs' => [-4.0, 'Heavy Vehicles', 'Trailer (truck)', -50000, '-2018', 0],
        'No inputs' => [0.0, '', '', 0, null, 0],
    ]);

    it('correctly gets the maximum loan amount', function (
        float $gst,
        string $assetType,
        string $employmentType,
        string $propertyOwner,
        int $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'gst_registered_term' => $gst,
            'employment_type' => $employmentType,
            'asset_type' => $assetType,
            'property_owner' => $propertyOwner,
        ]));

        expect($azora->getMaxLoanAmount())->toBe($expected);
    })->with([
        'Accelerate: Property owner => $50k cap' => [1.0, 'Motor Vehicle', 'Full Time', 'Yes', Definitions::ACCELERATE_PROPERTY_OWNER_LIMIT],
        'Accelerate: Non-property owner => $35k cap' => [1.0, 'Motor Vehicle', 'Full Time', 'No', Definitions::ACCELERATE_NON_PROPERTY_OWNER_LIMIT],
        'Streamline: Sole trader, <4 GST terms => $150k cap' => [3.0, 'Motor Vehicle', 'Self Employed - Sole Trader', 'Yes', Definitions::REDUCED_MAX_LOAN_AMOUNT],
        'Streamline: Full time, ≥4 GST terms, A-Asset => $250k cap' => [6.0, 'Yellow Goods', 'Full Time', 'Yes', Definitions::STANDARD_MAX_LOAN_AMOUNT],
        'Accelerate: Negative GST term but property owner => $50k cap' => [-3.0, 'Motor Vehicle', 'Full Time', 'Yes', Definitions::ACCELERATE_PROPERTY_OWNER_LIMIT],
        'Accelerate: No data => defaults to non-property owner => $35k cap' => [0, '', '', '', Definitions::ACCELERATE_NON_PROPERTY_OWNER_LIMIT],
    ]);
});
