<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\ANZEdge;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(ANZEdge::class, function () {
    it('correctly checks streamline property owner', function (
        string $residentialStatus,
        string $propertyOwner,
        bool $expected,
    ) {
        $anzEdge = new ANZEdge(Input::fromArray([
            'residential_status' => $residentialStatus,
            'property_owner' => $propertyOwner,
        ])->toArray());

        expect($anzEdge->isPropertyOwner())->toBe($expected);
    })->with([
        'Explicit property owner' => ['', 'Yes', true],
        'Explicit property non-owner' => ['', 'No', false],
        'Implicit property owner with mortgage' => ['Mortgage', '', true],
        'Implicit property owner with outright ownership' => ['Own Outright', '', true],
        'No input' => ['', '', false],
    ]);

    it('correctly checks streamline vendor type', function (
        string $vendorType,
        bool $expected,
    ) {
        $anzEdge = new ANZEdge(Input::fromArray([
            'vendor_type' => $vendorType,
        ])->toArray());

        expect($anzEdge->validVendorType())->toBe($expected);
    })->with([
        'Dealer' => ['Dealer', true],
        'Private Sale' => ['Private Sale', true],
        'Sale & Buy Back' => ['Sale & Buy Back', true],
        'Refinance' => ['Refinance', false],
        'No Vendor Type' => ['', false],
    ]);

    it('correctly checks streamline asset type', function (
        string $assetType,
        string $subAssetType,
        bool $expected,
    ) {
        $anzEdge = new ANZEdge(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ])->toArray());

        expect($anzEdge->validAssetType())->toBe($expected);
    })->with([
        'Motor Vehicle' => ['Motor Vehicle', '', true],
        'Yellow Goods' => ['Yellow Goods', '', false],
        'Motorbike - Road Registered' => ['Leisure Goods', 'Motorbike - Road Registered', true],
        'Leisure Goods - Caravan' => ['Leisure Goods', 'Caravan', false],
        'No input' => ['', '', false],
    ]);

    it('correctly checks streamline neg equity', function (
        ?string $vendorType,
        mixed $payoutAmount,
        mixed $tradeInAmount,
        mixed $deposit,
        mixed $vehiclePurchasePrice,
        bool $expected,
    ) {
        $anzEdge = new ANZEdge(Input::fromArray([
            'vendor_type' => $vendorType,
            'payout_amount' => $payoutAmount,
            'trade_in_amount' => $tradeInAmount,
            'deposit' => $deposit,
            'vehicle_purchase_price' => $vehiclePurchasePrice,
        ])->toArray());

        expect($anzEdge->validNegativeEquity())->toBe($expected);
    })->with([
        'Valid equities' => ['Dealer', 500, 200, 100, 10000, true],
        'Invalid equities' => ['Dealer', 5000, 0, 0, 10000, false],
        'Empty inputs' => ['', null, null, null, null, true],
        'Zero input values' => ['Dealer', 0, 0, 0, 0, true],
        'Negative input values' => ['Dealer', 5000, -5000, 5000, 10000, false],
        'Extremely large input values' => ['Dealer', 500, 200, 100, 999999999, true],
        'Missing fields' => ['Dealer', 7000, null, 2000, 10000, false],
    ]);
});
