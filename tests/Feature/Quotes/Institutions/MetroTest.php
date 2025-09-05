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
            0.5,
        ],
        'Non Property Owner with non electric Vehicle' => [
            2018,
            'Private Sale',
            'Motor Vehicle',
            '',
            50000.0,
            'New',
            'No',
            'No',
            2.5,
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
});
