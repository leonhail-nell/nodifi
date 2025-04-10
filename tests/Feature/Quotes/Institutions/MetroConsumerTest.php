<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\MetroConsumer;
use App\Quotes\Institutions\MetroConsumer\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(MetroConsumer::class, function () {
    it('correctly include non property owner loadings', function (
        string $residentialStatus,
        int $creditScore,
        float $expected,
    ) {
        $metro = new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'has_credit_score' => true,
            'credit_score_range' => $creditScore,
        ])->toArray(), [
            'client_age' => 0,
            'min_broker_fee' => 0,
            'max_broker_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'rate_add_ons' => [
                'Non property owner' => [
                    'Tier 1' => 1.0,
                    'Tier 2' => 1.5,
                    'Tier 3' => 2.0,
                ],
                'Electric Vehicle' => 0,
            ],
        ]);

        expect($metro->rateAddOns())->toBe($expected);
    })->with([
        'Boarding or Living with Parents' => ['Boarding', 0, 2.0],
        'Renter with low credit score' => ['Renter Agent', 600, 1.5],
        'Renter with high credit score' => ['Renter Agent', 800, 1.0],
        'No input' => ['', 0, 1.5],
    ]);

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
        ])->toArray(), [
            'client_age' => 0,
            'min_broker_fee' => 0,
            'max_broker_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'rate_add_ons' => [
                'Non property owner' => [
                    'Tier 1' => 0,
                    'Tier 2' => 0,
                    'Tier 3' => 0,
                ],
                'Electric Vehicle' => -1.0,
            ],
        ]);

        expect($metro->rateAddOns())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', 50000, 'New', -1.0],
        'Not Electric Vehicle' => ['No', 50000, 'New', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 50000, 'New', 0.0],
        'Full Electric with loan amount gt 90k' => ['Full Electric', 150000, 'New', 0.0],
        'Used Full Electric vehicle' => ['Full Electric', 50000, 'Used', 0.0],
        'No input' => ['', 0, '', 0.0],
    ]);

    it('correctly gets the rate collumn', function (
        int $vehicleAge,
        string $vehicleCondition,
        string $expected,
    ) {
        $metro = new Calculations(Input::fromArray([
            'vehicle_condition' => $vehicleCondition,
        ])->toArray(), [
            'client_age' => 0,
            'min_broker_fee' => 0,
            'max_broker_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'vehicle_age' => $vehicleAge,
            'rate_add_ons' => [
                'Non property owner' => [
                    'Tier 1' => 0,
                    'Tier 2' => 0,
                    'Tier 3' => 0,
                ],
                'Electric Vehicle' => 0.0,
            ],
        ]);

        expect($metro->getRatesColumn())->toBe($expected);
    })->with([
        'New vehicle condition' => [1, 'New', 'New'],
        '0-2 years vehicle age' => [2, 'Used', '0-2 years'],
        '3-5 years vehicle age' => [4, 'Used', '3-5 years'],
        '6+ years vehicle age' => [8, 'Used', '6+'],
        'No input' => [0, '', '0-2 years'],
    ]);

    it('correctly gets the over rate', function (
        string $residentialStatus,
        int $creditScore,
        float $expected,
    ) {
        $metro = new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'has_credit_score' => true,
            'credit_score_range' => $creditScore,
        ])->toArray(), [
            'client_age' => 0,
            'min_broker_fee' => 0,
            'max_broker_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'vehicle_age' => 0,
            'rate_add_ons' => [
                'Non property owner' => [
                    'Tier 1' => 0,
                    'Tier 2' => 0,
                    'Tier 3' => 0,
                ],
                'Electric Vehicle' => 0.0,
            ],
        ]);

        expect($metro->oversRate())->toBe($expected);
    })->with([
        'Tier 1' => ['Renter Agent', 800, .95],
        'Tier 2' => ['Renter Agent', 600, .90],
        'Tier 3' => ['Boarding', 0, .90],
        'No input' => ['', 0, .90],
    ]);
});
