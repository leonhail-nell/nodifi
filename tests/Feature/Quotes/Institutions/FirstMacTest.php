<?php

declare(strict_types=1);

use App\Nodifi\Serviceability\Calculator\FirstMac;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\FirstMac\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-06-23');
});

describe(FirstMac::class, function () {
    it('correctly determines non home owner loading', function (
        ?string $residentialStatus,
        ?string $propertyOwner,
        float $expected,
    ) {
        expect(new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'property_owner' => $propertyOwner,
        ])))->getNonHomeOwner()->toBe($expected);
    })->with([
        'Homeowner' => ['Mortgage - Owner Occupied', 'Yes', 0.0],
        'Renter Agent but a Homeowner' => ['Renter - Agent', 'Yes', 0.0],
        'Non Homeowner' => ['Boarder', 'No', 1.2],
        'No input' => [null, null, 1.2],
    ]);

    it('correctly determines electric vehicle discount', function (
        ?string $vehicleCondition,
        ?string $electricVehicle,
        float $expected,
    ) {
        expect(new Calculations(Input::fromArray([
            'vehicle_condition' => $vehicleCondition,
            'electric_vehicle' => $electricVehicle,
        ])))->getElectricVehicleDiscount()->toBe($expected);
    })->with([
        'New Full Electric' => ['New', 'Full Electric', -0.3],
        'Used Full Electric' => ['Used', 'Full Electric', 0.0],
        'Plug-in Hybrid' => ['New', 'Plug-in Hybrid', 0.0],
        'No input' => [null, null, 0.0],
    ]);
});
