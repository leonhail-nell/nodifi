<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\PlentiAutoMortgage;
use App\Quotes\Institutions\PlentiAutoMortgage\Calculations;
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
        ])->toArray(), [
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'ppsr' => 0,
            'client_age' => 0,
            'rateLoadings' => [
                'caravanNonAssetBacked' => .75,
                'motorbike' => 1.0,
                'assetAgeEot15years' => 2.0,
                'sevenYearTerm' => .5,
                'electricVehicleDiscount' => -.50,
            ],
        ]);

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
        ])->toArray(), [
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'ppsr' => 0,
            'client_age' => 0,
            'rateLoadings' => [
                'caravanNonAssetBacked' => .75,
                'motorbike' => 1.0,
                'assetAgeEot15years' => 2.0,
                'sevenYearTerm' => .5,
                'electricVehicleDiscount' => -.50,
            ],
        ]);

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
        ])->toArray(), [
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'ppsr' => 0,
            'client_age' => 0,
            'rateLoadings' => [
                'caravanNonAssetBacked' => .75,
                'motorbike' => 1.0,
                'assetAgeEot15years' => 2.0,
                'sevenYearTerm' => .5,
                'electricVehicleDiscount' => -.50,
            ],
        ]);

        expect($plentiAutoMortgage->getRateLoadings())->{'Electric Vehicle Discount'}->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -.5],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);

    it('correctly identifies property ownership', function (string $residentialStatus, string $propertyOwner, bool $expected) {
        $calculations = new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'property_owner' => $propertyOwner,
        ])->toArray(), [
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'ppsr' => 0,
            'client_age' => 0,
            'rateLoadings' => [
                'caravanNonAssetBacked' => .75,
                'motorbike' => 1.0,
                'assetAgeEot15years' => 2.0,
                'sevenYearTerm' => .5,
                'electricVehicleDiscount' => -.50,
            ],
        ]);

        expect($calculations->isPropertyOwner())->toBe($expected);
    })->with([
        'Mortgage' => ['Mortgage', '', true],
        'Own Outright' => ['Own Outright', '', true],
        'Renter Agent' => ['Renter Agent', '', false],
        'Renter Agent with explicit property owner' => ['Renter Agent', 'Yes', true],
        'Explicit property owner' => ['', 'Yes', true],
        'Explicit non-property owner' => ['', 'No', false],
        'Not specified' => ['', '', false],
    ]);
});
