<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\MetroConsumer;
use App\Quotes\Institutions\MetroConsumer\Calculations;
use App\Quotes\Institutions\MetroConsumer\Enums\VehicleAgeRange;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(MetroConsumer::class, function () {
    it('correctly include electric vehicle discount', function (
        string $electricVehicle,
        int $amountRequired,
        string $vehicleCondition,
        float $expected,
    ) {
        $metro = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
            'amount_required' => $amountRequired,
            'vehicle_condition' => $vehicleCondition,
            'property_owner' => 'Yes',
        ]));

        expect($metro->rateAddOns())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', 50000, 'New', -1.0],
        'Not Electric Vehicle' => ['No', 50000, 'New', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 50000, 'New', 0.0],
        'Full Electric with loan amount gt 90k' => ['Full Electric', 150000, 'New', 0.0],
        'Used Full Electric vehicle' => ['Full Electric', 50000, 'Used', 0.0],
        'No input' => ['', 0, '', 0.0],
    ]);

    it('correctly gets the vehicle age collumn', function (
        string $vehicleYear,
        string $vehicleCondition,
        VehicleAgeRange $expected,
    ) {
        test()->travelTo('2025-05-09');

        $metro = new Calculations(Input::fromArray([
            'vehicle_condition' => $vehicleCondition,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($metro->vehicleAgeRange())->toBe($expected);
    })->with([
        'New vehicle condition' => ['2024', 'New', VehicleAgeRange::New],
        '0-2 years vehicle age' => ['2023', 'Used', VehicleAgeRange::ZeroToTwoYears],
        '3-5 years vehicle age' => ['2021', 'Used', VehicleAgeRange::ThreeToFiveYears],
        '6+ years vehicle age' => ['2017', 'Used', VehicleAgeRange::SixPlusYears],
        'No input' => ['', '', VehicleAgeRange::ZeroToTwoYears],
    ]);
});
