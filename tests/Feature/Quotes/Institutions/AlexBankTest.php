<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\AlexBank;
use App\Quotes\Institutions\AlexBank\Calculations;
use App\Quotes\Institutions\AlexBank\KnockOut;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(AlexBank::class, function () {
    it('correctly gets max allowable term', function (
        float $vehicleYear,
        int $expected,
    ) {
        test()->travelTo('2025-05-05');

        $alexBank = new Calculations(Input::fromArray([
            'vehicle_year' => $vehicleYear,
        ]));

        expect($alexBank->getMaxAllowableTerm())->toBe($expected);
    })->with([
        'Vehicle with exact 8 years' => [2017, 84],
        'Vehicle with lt 8 years' => [2020, 84],
        'Vehicle with 8 and a half years' => [2016, 72],
        'Vehicle with exact 9 years' => [2016, 72],
        'Vehicle with 9 and a half years' => [2015, 60],
        'Vehicle with exact 10 years' => [2015, 60],
        'Vehicle with 10 and a half years' => [2014, 48],
        'Vehicle with exact 11 years' => [2014, 48],
        'Vehicle with 11 and a half years' => [2013, 36],
        'Vehicle with exact 12 years' => [2013, 36],
        'Vehicle with 12 and a half years' => [2012, 24],
        'Vehicle with exact 13 years' => [2012, 24],
        'Vehicle with 13 and a half years' => [2011, 12],
        'Vehicle with exact 14 years' => [2011, 12],
        'Vehicle with above 14 years of age' => [2001, 0],
    ]);

    it('correctly gets electic vehicle discount rate add on', function (
        string $electricVehicle,
        float $expected,
    ) {
        test()->travelTo('2025-05-05');

        $alexBank = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
            'vehicle_year' => 2025,
        ]));

        expect($alexBank->greenVehicleDiscountAddOn())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -1.0],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No input' => ['', 0.0],
    ]);

    it('correctly gets property owner discount rate add on', function (
        string $propertyOwner,
        float $expected,
    ) {
        $alexBank = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]));

        expect($alexBank->propertyOwnerDiscount())->toBe($expected);
    })->with([
        'Property Owner' => ['Yes', -0.5],
        'Non Property Owner' => ['No', 0.0],
        'No input' => ['', 0.0],
    ]);
});

describe(KnockOut::class, function () {
    it('correctly assess loan size knockout', function (
        string $propertyOwner,
        string $residentialStatus,
        float $amountRequired,
        string $expected,
    ) {
        $calc = new Calculations($input = (Input::fromArray([
            'property_owner' => $propertyOwner,
            'residential_status' => $residentialStatus,
            'amount_required' => $amountRequired,
        ])));
        $morris = new KnockOut($input, $calc);

        $morris->assessMaxLoanSize();

        expect($morris->summary())->{'maxLoanSize'}->toBe($expected);
    })->with([
        'Happy input' => ['Yes', 'Boarder', 90_000.0, 'Pass'],
        'Non eligible case' => ['No', 'Boarder', 100_000.0, 'Fail'],
        'Negative inputs' => ['Yes', 'Renter - Agent', -100_000.0, 'Pass'],
        'Extremely large inputs' => ['Yes', 'Boarder', 999_999_999_999.0, 'Fail'],
        'Empty input' => ['Yes', '', 100_000.0, 'Fail'],
        'Missing fields' => ['', '', 15_555.55, 'Pass'],
    ]);
});
