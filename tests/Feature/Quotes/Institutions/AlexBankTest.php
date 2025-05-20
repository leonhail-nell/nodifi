<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\AlexBank;
use App\Quotes\Institutions\AlexBank\Calculations;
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

    it('correctly gets 6 and 7 year rate add on', function (
        int $termRequested,
        int $vehicleYear,
        float $expected,
    ) {
        test()->travelTo('2025-05-05');

        $alexBank = new Calculations(Input::fromArray([
            'term_requested' => $termRequested,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($alexBank->rateAddOn())->toBe($expected);
    })->with([
        'less than 60 term months' => [24, 2011, 0.0],
        'exactly 60 term months' => [60, 2015, 0.0],
        'greater than 60 term months' => [72, 2017, 2.5],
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

        expect($alexBank->rateAddOn())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -1.0],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No input' => ['', 0.0],
    ]);
});
