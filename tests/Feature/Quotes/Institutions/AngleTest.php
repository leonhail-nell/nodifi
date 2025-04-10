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
        int $vehicleAge,
        string $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
            'residential_status' => $residentialStatus,
            'has_credit_score' => true,
            'credit_score_range' => $creditScore,
            'employment_type' => $employmentType,
        ])->toArray(), [
            'vehicle_age' => $vehicleAge,
            'ppsr' => 0,
            'lender_establishment_fee' => 0,
            'private_sale_fee' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'maximum_broker_fee' => 0,
        ]);

        expect($angle->getRateColumn())->toBe($expected);
    })->with([
        'Birthday Special' => ['Motor Vehicle', '', 9, 5, 'Mortgage', 900, 'Full Time', 2, 'Birthday Special'],
        'A+ Rate' => ['Motor Vehicle', '', 5, 3, 'Mortgage', 900, 'Full Time', 5, 'A+ Rate'],
        'ABN < 2 - EOT 15' => ['Motor Vehicle', '', 1, 1, 'Mortgage', 900, 'Full Time', 5, 'ABN < 2 - EOT 15'],
        'ABN >2years, <1 or no GST' => ['Motor Vehicle', '', 2, 0, 'Mortgage', 900, 'Full Time', 5, 'ABN >2years, <1 or no GST'],
        'ABN >2 - EOT 10' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 0, 'ABN >2 - EOT 10'],
        'ABN >2 - EOT 15' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 12, 'ABN >2 - EOT 15'],
        'ABN >2 - EOT 20' => ['', '', 4, 4, '', 0, '', 20, 'ABN >2 - EOT 20'],
        'ABN >2 - EOT 20' => ['', '', 4, 4, '', '', '', 20, 'ABN >2 - EOT 20'],
    ]);

    it('correctly identifies rate column based on end of term age', function (
        int $vehicleAge,
        string $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'asset_type' => 'Motor Vehicle',
            'sub_asset_type' => '',
            'abn_registered_term' => 4,
            'gst_registered_term' => 4,
            'residential_status' => 'Renter - Agent',
            'credit_score_range' => 500,
            'employment_type' => 'Full Time',
        ])->toArray(), [
            'vehicle_age' => $vehicleAge,
            'ppsr' => 0,
            'lender_establishment_fee' => 0,
            'private_sale_fee' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'maximum_broker_fee' => 0,
        ]);

        expect($angle->getRateColumn())->toBe($expected);
    })->with([
        'EOT 10' => [0, 'ABN >2 - EOT 10'],
        'EOT 15' => [12, 'ABN >2 - EOT 15'],
        'EOT 20' => [20, 'ABN >2 - EOT 20'],
    ]);

    it('correctly identifies rate discount', function (
        int $vehicleAge,
        float $naf,
        float $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'residential_status' => 'Mortgage',
            'asset_type' => 'Motor Vehicle',
            'abn_registered_term' => 8,
            'gst_registered_term' => 4,
            'has_credit_score' => true,
            'credit_score_range' => 600,
            'employment_type' => 'Full Time',
            'amount_required' => $naf,
        ])->toArray(), [
            'vehicle_age' => $vehicleAge,
            'ppsr' => 0,
            'lender_establishment_fee' => 0,
            'private_sale_fee' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'maximum_broker_fee' => 0,
            'rate_discount' => -.5,
        ]);

        expect($angle->getRateDiscount())->toBe($expected);
    })->with([
        'Eligible with naf gt 300000' => [5, 400000.0, -.5],
        'Birthday Special with naf gt 300000' => [2, 400000.0, -.5],
        'Naf lt 300000' => [2, 10000.0, 0.0],
        'Zero values' => [0, 0, 0.0],
    ]);
});
