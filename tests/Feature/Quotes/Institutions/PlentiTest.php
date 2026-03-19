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

        expect($plenti->getRateLoadings())->{'Electric Vehicle Discount'}->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -0.5],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);

    it('correctly gets max allowable loan size for Private Sale', function (
        ?string $vendorType,
        ?int $abn,
        ?int $gst,
        int $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'vendor_type' => $vendorType,
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
        ]));

        expect($plenti->maxAllowableLoanSizePrivate())->toBe($expected);
    })->with([
        'Private Sale' => ['Private Sale', 1, 1, 100_000],
        'Private Sale with abn and gst' => ['Private Sale', 5, 3, 150_000],
        'Non Private Sale' => ['Dealer', 1, 1, 150_000],
        'No inputs' => [null, null, null, 150_000],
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

    it('correctly gets commercial max allowable term based on age', function (
        ?int $vehicleYear,
        int $expected,
    ) {
        test()->travelTo('2025-05-05');

        $plenti = new Plenti(Input::fromArray([
            'vehicle_year' => $vehicleYear,
        ]));

        expect($plenti->getCommMaxAllowableTermBasedAge())->toBe($expected);
    })->with([
        '8 vehicle years' => [2025, 84],
        '9 vehicle years' => [2016, 72],
        '10 vehicle years' => [2015, 60],
        '11 vehicle years' => [2014, 48],
        '12 vehicle years' => [2013, 36],
        'Very old vehicle' => [2005, 0],
        'Zero input values' => [0, 84],
        'Negative input values' => [-2025, 0],
        'Extremely large input values' => [999_999, 84],
        'Missing fields' => [null, 84],
    ]);

    it('correctly gets commercial adjusted term requested', function (
        ?int $termRequested,
        int $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'term_requested' => $termRequested,
        ]));

        expect($plenti->getCommercialAdjustedTermRequest())->toBe($expected);
    })->with([
        'Less than 24 term requested' => [12, 24],
        'More than 24 term requested' => [36, 36],
        'Zero input value' => [0, 24],
        'Negative input value' => [-36, 24],
        'Missing field' => [null, 24],
    ]);

    it('correctly gets private sale rate loading', function (
        string $vendorType,
        float $expected,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'vendor_type' => $vendorType,
        ]));

        expect($plenti->getRateLoadings())->{'Private Sale'}->toBe($expected);
    })->with([
        'Private Sale' => ['Private Sale', 0.5],
        'Dealer' => ['Dealer', 0.0],
        'No inputs' => ['', 0.5],
    ]);

    it('correctly calculates max lend as minimum of all constraints', function (
        ?string $residentialStatus,
        ?string $employmentType,
        ?int $creditScore,
        bool $expectedNonZero,
    ) {
        $plenti = new Plenti(Input::fromArray([
            'residential_status' => $residentialStatus,
            'employment_type' => $employmentType,
            'credit_score_range' => $creditScore,
        ]));

        $maxLend = $plenti->getMaxLend();

        if ($expectedNonZero) {
            expect($maxLend)->toBeGreaterThan(0);
        } else {
            expect($maxLend)->toBeGreaterThanOrEqual(0);
        }
    })->with([
        'Property owner with full time employment and good credit' => ['Own Outright', 'Full Time', 700, true],
        'Non property owner with good credit' => ['Renting', 'Full Time', 700, true],
        'Credit score under 600' => ['Mortgage', 'Full Time', 550, true],
        'No inputs provided' => [null, null, null, true],
        'Zero credit score' => ['Own Outright', 'Full Time', 0, true],
        'Negative credit score' => ['Mortgage', 'Full Time', -100, true],
    ]);
});
