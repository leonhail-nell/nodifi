<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Metro;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-04-07');
});

describe(Metro::class, function () {
    it('correctly assess loan size knockout', function (
        float $amountRequired,
        string $expected,
    ) {
        $metro = new Metro(Input::fromArray([
            'amount_required' => $amountRequired,
        ]));

        expect($metro->getKnockOuts())->{'Loan Size'}->toBe($expected);
    })->with([
        'Less than 1M' => [500000.0, 'Pass'],
        'More than 1M' => [1200000.0, 'Fail'],
        'No inputs' => [0.0, 'Pass'],
    ]);

    it('sums all the rate loadings and discounts', function (
        ?int $vehicleYear,
        string $vendorType,
        string $assetType,
        string $subAssetType,
        float $amountRequired,
        string $vehicleCondition,
        string $electricVehicle,
        string $propertyOwner,
        float $expected,
    ) {
        test()->travelTo('2025-05-05');

        $metro = new Metro(Input::fromArray([
            'vehicle_year' => $vehicleYear,
            'vendor_type' => $vendorType,
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'amount_required' => $amountRequired,
            'vehicle_condition' => $vehicleCondition,
            'electric_vehicle' => $electricVehicle,
            'property_owner' => $propertyOwner,
        ]));

        expect($metro->getRateLoadings())->toBe($expected);
    })->with([
        'Property Owner with Motor Vehicle 7 yr age' => [
            2018,
            'Private Sale',
            'Motor Vehicle',
            '',
            50000.0,
            'New',
            'Full Electric',
            'Yes',
            0.0,
        ],
        'Non Property Owner with non electric Vehicle' => [
            2018,
            'Refinance',
            'Motor Vehicle',
            '',
            50000.0,
            'New',
            'No',
            'No',
            2.0,
        ],
        'Property Owner with Other Equipment - Solar Equipment' => [
            2015,
            'Dealer',
            'Other Equipment',
            'Solar Equipment',
            100000.0,
            'Used',
            'No',
            'Yes',
            1.75,
        ],
        'Property Owner with Other Equipment - Medical Equipment' => [
            2015,
            'Dealer',
            'Other Equipment',
            'Medical Equipment',
            100000.0,
            'Used',
            'No',
            'Yes',
            2.75,
        ],
        'Non property Owner with Other Equipment - Solar Equipment' => [
            2015,
            'Dealer',
            'Other Equipment',
            'Solar Equipment',
            100000.0,
            'Used',
            'No',
            'No',
            2.75,
        ],
        'No inputs' => [
            null,
            '',
            '',
            '',
            0.0,
            '',
            '',
            '',
            1.75,
        ],
    ]);

    it('correctly gets the naf', function (
        int $amountRequired,
        int $brokerFee,
        float $expected,
    ) {
        $metro = new Metro(Input::fromArray([
            'amount_required' => $amountRequired,
            'requested_broker_fee' => $brokerFee,
        ]));

        expect($metro->getNAF())->toBe($expected);
    })->with([
        'Happy inputs' => [70_000, 990, 70_000.0],
        'Negative inputs' => [-70_000, -990, -70_000.0],
        'No inputs' => [0, 0, 0.0],
    ]);

    it('correctly gets the lender fee', function (
        int $brokerFee,
        float $expected,
    ) {
        $metro = new Metro(Input::fromArray([
            'requested_broker_fee' => $brokerFee,
        ]));

        expect($metro->getLenderFee())->toBe($expected);
    })->with([
        'Happy inputs' => [990, 275.0],
        'Negative inputs' => [-990, 275.0],
        'No inputs' => [0, 275.0],
    ]);

    it('correctly assesses Motor Vehicle knockout', function (
        string $assetType,
        string $vendorType,
        float $naf,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'asset_type' => $assetType,
            'vendor_type' => $vendorType,
            'amount_required' => $naf,
        ]));

        expect($streamline->isMotorVehicleWithinMaxNaf())->toBe($expected);
    })->with([
        'Motor Vehicle ≤ 150k' => ['Motor Vehicle', 'Dealer', 150_000, true],
        'Motor Vehicle > 150k' => ['Motor Vehicle', 'Dealer', 151_000, false],
        'Other asset type' => ['Other Equipment', 'Dealer', 200_000, true],
        'Zero NAF' => ['Motor Vehicle', 'Dealer', 0.0, true],
        'Negative NAF' => ['Motor Vehicle', 'Dealer', -100_000, true],
        'Extremely large NAF' => ['Motor Vehicle', 'Dealer', 9_999_999_999, false],
        'Missing fields' => ['', '', 0.0, true],
    ]);

    it('correctly assesses Heavy Vehicle knockout', function (
        string $assetType,
        string $vendorType,
        float $naf,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'asset_type' => $assetType,
            'vendor_type' => $vendorType,
            'amount_required' => $naf,
        ]));

        expect($streamline->isHeavyVehicleWithinMaxNaf())->toBe($expected);
    })->with([
        'Dealer ≤ 250k' => ['Heavy Vehicles', 'Dealer', 250_000, true],
        'Private Sale ≤ 250k' => ['Heavy Vehicles', 'Private Sale', 200_000, true],
        'Dealer > 250k' => ['Heavy Vehicles', 'Dealer', 300_000, false],
        'Non heavy vehicle' => ['Motor Vehicle', 'Dealer', 200_000, true],
        'Invalid vendor' => ['Heavy Vehicles', 'Invalid', 200_000, false],
        'Zero NAF' => ['Heavy Vehicles', 'Dealer', 0.0, true],
        'Negative NAF' => ['Heavy Vehicles', 'Dealer', -50_000, true],
        'Extremely large NAF' => ['Heavy Vehicles', 'Dealer', 9_999_999_999, false],
        'Missing fields' => ['', '', 0.0, true],
    ]);

    it('correctly assesses Agricultural / Yellow Goods knockout', function (
        string $assetType,
        string $subAssetType,
        string $vendorType,
        float $naf,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'vendor_type' => $vendorType,
            'amount_required' => $naf,
        ]));

        expect($streamline->isAgriculturalGoodsWithinMaxNaf())->toBe($expected);
    })->with([
        'Yellow Goods ≤ 250k Dealer' => ['Yellow Goods', '', 'Dealer', 200_000, true],
        'Agricultural Machinery ≤ 250k Private' => ['Agricultural Machinery', '', 'Private Sale', 150_000, true],
        'Material Handling ≤ 250k Dealer' => ['Other Equipment', 'Material Handling - Fork Lifts, Scissor Lifts, etc', 'Dealer', 200_000, true],
        'Over 250k Dealer' => ['Agricultural Machinery', '', 'Dealer', 300_000, false],
        'Other asset type' => ['Motor Vehicle', '', 'Dealer', 200_000, true],
        'Invalid vendor' => ['Yellow Goods', '', 'Unknown', 100_000, false],
        'Zero NAF' => ['Yellow Goods', '', 'Dealer', 0.0, true],
        'Negative NAF' => ['Yellow Goods', '', 'Dealer', -150_000, true],
        'Extremely large NAF' => ['Yellow Goods', '', 'Dealer', 10_000_000_000, false],
        'Missing fields' => ['', '', '', 0.0, true],
    ]);

    it('fails for ineligible asset types', function (
        string $assetType,
        string $subAssetType,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($streamline->isEligibleAssetType())->toBe($expected);
    })->with([
        'Prime Mover' => ['Heavy Vehicles', 'Prime Mover', false],
        'Motorhome' => ['Other Equipment', 'Motorhome', false],
        'Other Leisure' => ['Other Equipment', 'Other Leisure', false],
        'Solar Equipment allowed' => ['Other Equipment', 'Solar Equipment', true],
        'Medical Equipment' => ['Other Equipment', 'Medical Equipment', false],
        'Invalid sub_asset_type' => ['Other Equipment', 'Invalid Type', true],
        'Empty sub_asset_type' => ['Other Equipment', '', true],
    ]);

    it('applies low doc industrial plant rules correctly', function (
        string $subAssetType,
        string $vendorType,
        float $naf,
        int $vehicleYear,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'sub_asset_type' => $subAssetType,
            'vendor_type' => $vendorType,
            'amount_required' => $naf,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($streamline->isLowDocRulesIndustrialPlantWithinLimit())->toBe($expected);
    })->with([
        'Industrial Plant OK' => ['Industrial Plant - Lathes, Presses, etc', 'Dealer', 100_000, 2023, true],
        'Industrial Plant > 100k' => ['Industrial Plant - Lathes, Presses, etc', 'Dealer', 120_000, 2023, false],
        'Industrial Plant age > 3' => ['Industrial Plant - Lathes, Presses, etc', 'Dealer', 100_000, 2020, false],
        'Solar Equipment OK' => ['Solar Equipment', 'Dealer', 100_000, 2022, true],
        'Zero NAF' => ['Industrial Plant - Lathes, Presses, etc', 'Dealer', 0.0, 2, false],
        'Negative NAF' => ['Industrial Plant - Lathes, Presses, etc', 'Dealer', -100_000, 2, false],
        'Missing fields' => ['', '', 0.0, 0, true],
    ]);

    it('fails when GST registration is under 2 years', function (
        ?int $abnYears,
        ?int $gstYears,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'abn_registered_term' => $abnYears,
            'gst_registered_term' => $gstYears,
        ]));

        expect($streamline->isGstRegisteredOverTwoYears())->toBe($expected);
    })->with([
        'ABN > 0 and GST < 2' => [3, 1, false],
        'ABN > 0 and GST ≥ 2' => [3, 2, true],
        'Empty ABN' => [0, 1, true],
        'Negative values' => [-1, -2, true],
        'Extremely large values' => [9999, 9999, true],
        'Missing fields' => [null, null, true],
    ]);

    it('assesses asset-backed deal correctly', function (
        string $assetType,
        string $vendorType,
        float $amountRequired,
        float $vehiclePrice,
        float $deposit,
        string $propertyOwner,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'asset_type' => $assetType,
            'vendor_type' => $vendorType,
            'amount_required' => $amountRequired,
            'vehicle_purchase_price' => $vehiclePrice,
            'deposit' => $deposit,
            'property_owner' => $propertyOwner,
        ]));

        expect($streamline->isAssetBackedDeal())->toBe($expected);
    })->with([
        'Property owner always passes' => ['Motor Vehicle', 'Dealer', 150_000, 200_000, 0, 'Yes', true],
        'Dealer car ≤100k and ≥30% deposit' => ['Motor Vehicle', 'Dealer', 90_000, 100_000, 40_000, 'No', true],
        'Dealer car <30% deposit' => ['Motor Vehicle', 'Dealer', 90_000, 100_000, 20_000, 'No', false],
        'Non property owner non-car' => ['Other Equipment', 'Dealer', 90_000, 100_000, 40_000, 'No', false],
        'Zero and negative values' => ['Motor Vehicle', 'Dealer', 0.0, 0.0, -1_000.0, 'No', false],
        'Extremely large values' => ['Motor Vehicle', 'Dealer', 9_999_999_999, 9_999_999_999, 1_000_000_000, 'No', false],
        'Missing fields' => ['', '', 0.0, 0.0, 0.0, 'No', false],
    ]);

    it('fails for sale & buyback or refinance', function (
        string $vendorType,
        bool $expected,
    ) {
        $streamline = new Metro(Input::fromArray([
            'vendor_type' => $vendorType,
        ]));

        expect($streamline->isSaleBuybackOrRefinance())->toBe($expected);
    })->with([
        'Sale & Buyback' => ['Sale & Buyback', false],
        'Refinance' => ['Refinance', false],
        'Dealer' => ['Dealer', true],
        'Invalid vendor' => ['Unknown', true],
        'Missing vendor type' => ['', true],
    ]);
});
