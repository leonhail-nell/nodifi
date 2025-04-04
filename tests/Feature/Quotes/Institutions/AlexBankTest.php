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
        float $vehicleAge,
        int $expected,
    ) {
        $alexBank = new Calculations(Input::fromArray([])->toArray(), [
            'lender_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'max_allowable_residual' => 0,
            'max_allowable_ltv' => 0,
            'vehicle_age' => $vehicleAge,
        ]);

        expect($alexBank->getMaxAllowableTerm())->toBe($expected);
    })->with([
        'Vehicle with exact 8 years' => [8, 84],
        'Vehicle with lt 8 years' => [5, 84],
        'Vehicle with 8 and a half years' => [8.5, 72],
        'Vehicle with exact 9 years' => [9, 72],
        'Vehicle with 9 and a half years' => [9.5, 60],
        'Vehicle with exact 10 years' => [10, 60],
        'Vehicle with 10 and a half years' => [10.5, 48],
        'Vehicle with exact 11 years' => [11, 48],
        'Vehicle with 11 and a half years' => [11.5, 36],
        'Vehicle with exact 12 years' => [12, 36],
        'Vehicle with 12 and a half years' => [12.5, 24],
        'Vehicle with exact 13 years' => [13, 24],
        'Vehicle with 13 and a half years' => [13.5, 12],
        'Vehicle with exact 14 years' => [14, 12],
        'Vehicle with above 14 years of age' => [24, 0],
    ]);

    it('correctly gets 6 and 7 year rate add on', function (
        int $termRequested,
        int $vehicleAge,
        float $expected,
    ) {
        $alexBank = new Calculations(Input::fromArray([
            'term_requested' => $termRequested,
        ])->toArray(), [
            'vehicle_age' => $vehicleAge,
            'rateAddOns' => [
                'green vehicle discount' => -1.0,
                '6 and 7 year term loading' => 2.5,
            ],
        ]);

        expect($alexBank->rateAddOn())->toBe($expected);
    })->with([
        'less than 60 term months' => [24, 14, 0.0],
        'exactly 60 term months' => [60, 10, 0.0],
        'greater than 60 term months' => [72, 8, 2.5],
    ]);

    it('correctly gets electic vehicle discount rate add on', function (
        string $electricVehicle,
        float $expected,
    ) {
        $alexBank = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
        ])->toArray(), [
            'vehicle_age' => 0,
            'rateAddOns' => [
                'green vehicle discount' => -1.0,
                '6 and 7 year term loading' => 2.5,
            ],
        ]);

        expect($alexBank->rateAddOn())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -1.0],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No input' => ['', 0.0],
    ]);
});
