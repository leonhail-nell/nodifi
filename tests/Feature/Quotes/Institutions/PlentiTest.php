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

    it('correctly assess tier knockout', function (
        ?int $creditScoreRange,
        ?string $loanProduct,
        string $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'loan_product' => $loanProduct,
            'credit_score_range' => $creditScoreRange,
        ]));

        expect($plenti->getKnockOuts())->{'Tier'}->toBe($expected);
    })->with([
        'Commercial Asset' => [800, 'Commercial Asset', 'Pass'],
        'Consumer asset with high credit score' => [800, 'Consumer Asset', 'Pass'],
        'Exteremely large inputs' => [999_999_999, 'Consumer Asset', 'Pass'],
        'Negative inputs' => [-800, 'Commercial Asset', 'Pass'],
        'Empty inputs' => [0, '', 'Pass'],
        'Missing inputs' => [null, null, 'Pass'],
    ]);

    it('correctly gets employment knockout status', function (
        ?string $employmentType,
        ?int $termCurrentEmployment,
        string $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'employment_type' => $employmentType,
            'term_current_employment' => $termCurrentEmployment,
        ]));

        expect($plenti->getKnockOuts())->{'Employment'}->toBe($expected);
    })->with([
        '12 years self employed' => ['Self Employed - Company', 12, 'Pass'],
        '6 years casual employment' => ['Casual', 6, 'Pass'],
        '3 years part time employed' => ['Part Time', 3, 'Pass'],
        '2 years full time employed' => ['Full Time', 2, 'Pass'],
        'Invalid equities' => ['Casual', 4, 'Fail'],
        'Empty inputs' => [null, null, 'Pass'],
        'Zero input values' => ['Full Time', 0, 'Pass'],
        'Negative input values' => ['Full Time', -4, 'Pass'],
        'Extremely large input values' => ['Full Time', 999999999, 'Pass'],
        'Missing fields' => [null, 4, 'Pass'],
    ]);
});
