<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Angle;
use App\Quotes\Institutions\Angle\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Angle::class, function () {
    it('correctly identifies rate column', function (
        string $assetType,
        string $subAssetType,
        int $abn,
        int $gst,
        string $residentialStatus,
        mixed $creditScore,
        string $employmentType,
        int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-06');

        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
            'residential_status' => $residentialStatus,
            'has_credit_score' => true,
            'credit_score_range' => $creditScore,
            'employment_type' => $employmentType,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->getRateColumn())->toBe($expected);
    })->with([
        'Birthday Special' => ['Motor Vehicle', '', 9, 5, 'Mortgage - Owner Occupied', 900, 'Full Time', 2023, 'Birthday Special'],
        'A+ Rate' => ['Motor Vehicle', '', 5, 3, 'Mortgage - Owner Occupied', 900, 'Full Time', 2020, 'A+ Rate'],
        'ABN < 2 - EOT 15' => ['Motor Vehicle', '', 1, 1, 'Mortgage - Owner Occupied', 900, 'Full Time', 2020, 'ABN < 2 - EOT 15'],
        'ABN >2years, <1 or no GST' => ['Motor Vehicle', '', 2, 0, 'Mortgage - Owner Occupied', 900, 'Full Time', 2020, 'ABN >2years, <1 or no GST'],
        'ABN >2 - EOT 10' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 2025, 'ABN >2 - EOT 10'],
        'ABN >2 - EOT 15' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 2013, 'ABN >2 - EOT 15'],
        'ABN >2 - EOT 20' => ['', '', 4, 4, '', 0, '', 2004, 'ABN >2 - EOT 20'],
        'ABN >2 - EOT 20' => ['', '', 4, 4, '', '', '', 2005, 'ABN >2 - EOT 20'],
    ]);

    it('correctly identifies rate column based on end of term age', function (
        int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-07');

        $angle = new Calculations(Input::fromArray([
            'asset_type' => 'Motor Vehicle',
            'sub_asset_type' => '',
            'abn_registered_term' => 4,
            'gst_registered_term' => 4,
            'residential_status' => 'Renter - Agent',
            'credit_score_range' => 500,
            'employment_type' => 'Full Time',
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->getRateColumn())->toBe($expected);
    })->with([
        'EOT 10' => [2025, 'ABN >2 - EOT 10'],
        'EOT 15' => [2013, 'ABN >2 - EOT 15'],
        'EOT 20' => [2005, 'ABN >2 - EOT 20'],
    ]);

    it('correctly identifies rate discount', function (
        int $vehicleYear,
        float $naf,
        float $expected,
    ) {
        test()->travelTo('2025-05-07');
        $angle = new Calculations(Input::fromArray([
            'residential_status' => 'Mortgage - Owner Occupied',
            'asset_type' => 'Motor Vehicle',
            'abn_registered_term' => 8,
            'gst_registered_term' => 4,
            'has_credit_score' => true,
            'credit_score_range' => 600,
            'employment_type' => 'Full Time',
            'amount_required' => $naf,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->getRateDiscount())->toBe($expected);
    })->with([
        'Eligible with naf gt 300000' => [2020, 400000.0, -.5],
        'Birthday Special with naf gt 300000' => [2023, 400000.0, -.5],
        'Naf lt 300000' => [2023, 10000.0, 0.0],
        'Zero values' => [0, 0, 0.0],
    ]);
});
