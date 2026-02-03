<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\WisrAuto;
use App\Quotes\Institutions\WisrAuto\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes', 'Quotes-Wisr-Auto');

describe(WisrAuto::class, function () {
    it('correctly get discount applied', function (
        string $assetBroker,
        ?float $customerDiscountRate,
        ?float $discountApplied,
    ) {
        $wisr = new Calculations(Input::fromArray([
            'asset_broker' => $assetBroker,
            'customer_discount_rate' => $customerDiscountRate,
            'requested_broker_fee' => 100,
        ]));

        expect($wisr->getDiscountApplied())->toBe($discountApplied);
    })->with([
        'Non-asset broker' => ['No', 0.0, 1.0],
        'Asset broker non-eligible (zero rate)' => ['Yes', 0.0, 0.0],
        'Asset broker eligible (low rate)' => ['Yes', 1.0, 1.0],
        'Asset broker eligible (high rate)' => ['Yes', 5.0, 2.0],
    ]);

    it('correctly determines initial allowable term age', function (string $year, int $expected) {
        test()->travelTo('2025-05-20');

        expect(new Calculations(Input::fromArray([
            'vehicle_year' => $year,
        ])))->getInitialAllowableTermAge()->toBe($expected);
    })->with([
        'New car' => ['2025', 84],
        'Older car' => ['2015', 84],
        '14 years old' => ['2011', 60],
        '16 years old' => ['2009', 36],
        '18 years old' => ['2007', 0],
    ]);

    it('returns correct maximum broker fee based on amount required', function (?float $amountRequired, float $expected) {
        expect(new Calculations(Input::fromArray([
            'amount_required' => $amountRequired,
        ]))->getMaximumBrokerFee())->toBe($expected);
    })->with([
        'amount 50k and above' => [50_000, 2_500],
        'amount between 20k and 49,999' => [20_000, 2_000],
        'amount below 20k' => [10_000, 990],
        'Extremely large inputs' => [999_999_999, 2_500],
        'Negative inputs' => [-50_000, 990],
        'Empty inputs' => [0, 990],
        'Missing inputs' => [null, 990],
    ]);

    it('returns correct maximum lend amount', function (
        ?string $subAssetType,
        ?int $clientAge,
        int $creditScoreRange,
        ?string $residentialStatus,
        float $expected,
    ) {
        expect(new Calculations(Input::fromArray([
            'sub_asset_type' => $subAssetType,
            'client_age' => $clientAge,
            'credit_score_range' => $creditScoreRange,
            'residential_status' => $residentialStatus,
        ])))->getMaxLend()->toBe($expected);
    })->with([
        'Motorbike boarder living at home' => ['Motorbike - Road Registered', null, 500, 'Boarder', 30_000],
        'Motorbike credit score less than 450' => ['Motorbike - Road Registered', null, 400, 'Mortgage - Owner Occupied', 35_000],
        'Motorbike home owner' => ['Motorbike - Road Registered', null, 500, 'Mortgage - Owner Occupied', 65_000],
        'Motorbike renters' => ['Motorbike - Road Registered', null, 500, 'Renter - Agent', 50_000],
        'Client age less than 26' => [null, 25, 500, null, 35_000],
        'Credit score more than 640' => [null, 30, 650, null, 150_000],
        'Credit score less than 449' => [null, 30, 400, null, 80_000],
        'Non-motorbike default' => [null, 30, 500, null, 35_000],
    ]);

    it('returns correct rate loadings', function (
        ?string $electricVehicle,
        int $termRequested,
        ?string $subAssetType,
        string $vehicleYear,
        float $expected,
    ) {
        expect(new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
            'term_requested' => $termRequested,
            'sub_asset_type' => $subAssetType,
            'vehicle_year' => $vehicleYear,
        ])))->getRateLoadings()->toBe($expected);
    })->with([
        'No loadings' => [null, 60, null, '2020', 0.0],
        'Electric vehicle discount' => ['Full Electric', 60, null, '2020', -0.5],
        'Seven year term loading' => [null, 84, null, '2025', 0.0],
        'Caravan discount' => [null, 60, 'Caravan', '2020', -0.5],
        'Motorbike add on' => [null, 60, 'Motorbike - Road Registered', '2020', 1.0],
        'Multiple loadings: electric and seven year' => ['Full Electric', 84, null, '2025', -0.5],
        'Multiple loadings: caravan and motorbike' => [null, 60, 'Caravan', '2020', -0.5],
    ]);
});
