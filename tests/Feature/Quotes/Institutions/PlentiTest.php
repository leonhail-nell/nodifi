<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Plenti;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

describe(Plenti::class, function () {
    it('correctly gets electric vehicle discount rate add on', function (
        string $electricVehicle,
        float $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
        ]));

        expect($plenti->getRateLoadings())->{'Electric Vehicle Disount'}->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -.5],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);

    it('correctly gets max allowable loan size for Private Sale', function (
        ?string $vendorType,
        int $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'vendor_type' => $vendorType,
        ]));

        expect($plenti->maxAllowableLoanSizePrivate())->toBe($expected);
    })->with([
        'Private Sale' => ['Private Sale', 100_000],
        'Non Private Sale' => ['Dealer', 150_000],
        'No inputs' => [null, 150_000],
    ]);

    it('correctly gets max allowable loan size for Dealer', function (
        ?int $abn,
        ?int $gst,
        int $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
        ]));

        expect($plenti->maxAllowableLoanSizeDealer())->toBe($expected);
    })->with([
        'with 5 year ABN registered term' => [5, 3, 150_000],
        'with 1 year GST registered term' => [3, 1, 100_000],
        'with just GST registered term' => [null, 3, 40_000],
        'No inputs' => [null, null, 30_000],
    ]);
});
