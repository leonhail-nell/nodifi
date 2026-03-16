<?php

declare(strict_types=1);

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\FinanceOneCommercial\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2026-01-01');
});

it('does not apply age loading when asset age at end of term is exactly 25 years', function () {
    // AgeEOT = (2026 - 2006) + 60/12 = 20 + 5 = 25 — not inclusive, so no +2 loading
    $calculations = new Calculations(Input::fromArray([
        'loan_product' => 'Commercial Asset',
        'amount_required' => 78000.0,
        'term_requested' => 60,
        'balloon_requested' => 0,
        'payment_terms' => 'In Arrears',
        'residential_status' => 'Mortgage',
        'employment_type' => 'Self Employed - Sole Trader',
        'credit_history' => 'Credit Issues',
        'business_income_verification_method' => 'Self Declaration',
        'has_credit_score' => false,
        'credit_score_range' => 0,
        'asset_type' => 'Motor Vehicle',
        'sub_asset_type' => null,
        'vendor_type' => 'Dealer',
        'vehicle_condition' => 'Used',
        'vehicle_year' => 2006,
        'requested_broker_fee' => 990.0,
        'requested_writing_rate' => 0.0,
        'customer_discount_rate' => 0.0,
        'brokerage_amount' => 0.0,
        'term_current_employment' => 0,
        'previous_bankrupt' => 'No',
        'property_owner' => 'Yes',
        'abn_registered_term' => 3.38,
        'gst_registered_term' => 3.38,
        'gap_between_jobs' => 0,
        'deposit' => 8000,
        'vehicle_purchase_price' => 80000.0,
        'payout_amount' => 0.0,
        'trade_in_amount' => 0.0,
        'client_age' => 2025,
        'use_defaults' => 'No',
        'asset_broker' => 'No',
        'electric_vehicle' => 'No',
    ]));

    expect($calculations->getRateLoadings())->toBe(0.0);
});

it('applies age loading when asset age at end of term exceeds 25 years', function () {
    // AgeEOT = (2026 - 2005) + 60/12 = 21 + 5 = 26 — greater than 25, so +2 loading
    $calculations = new Calculations(Input::fromArray([
        'loan_product' => 'Commercial Asset',
        'amount_required' => 78000.0,
        'term_requested' => 60,
        'balloon_requested' => 0,
        'payment_terms' => 'In Arrears',
        'residential_status' => 'Mortgage',
        'employment_type' => 'Self Employed - Sole Trader',
        'credit_history' => 'Credit Issues',
        'business_income_verification_method' => 'Self Declaration',
        'has_credit_score' => false,
        'credit_score_range' => 0,
        'asset_type' => 'Motor Vehicle',
        'sub_asset_type' => null,
        'vendor_type' => 'Dealer',
        'vehicle_condition' => 'Used',
        'vehicle_year' => 2005,
        'requested_broker_fee' => 990.0,
        'requested_writing_rate' => 0.0,
        'customer_discount_rate' => 0.0,
        'brokerage_amount' => 0.0,
        'term_current_employment' => 0,
        'previous_bankrupt' => 'No',
        'property_owner' => 'Yes',
        'abn_registered_term' => 3.38,
        'gst_registered_term' => 3.38,
        'gap_between_jobs' => 0,
        'deposit' => 8000,
        'vehicle_purchase_price' => 80000.0,
        'payout_amount' => 0.0,
        'trade_in_amount' => 0.0,
        'client_age' => 2025,
        'use_defaults' => 'No',
        'asset_broker' => 'No',
        'electric_vehicle' => 'No',
    ]));

    expect($calculations->getRateLoadings())->toBe(2.0);
});

it('identifies Plus Product has correct asset type', function (
    AssetType $assetType,
    ?AssetTypeOtherEquipment $subAssetType,
    bool $expected,
) {
    $financeOneCommercial = new Calculations(Input::fromArray([
        'loan_product' => 'Commercial Asset',
        'amount_required' => 78000.0,
        'term_requested' => 60,
        'balloon_requested' => 0,
        'payment_terms' => 'In Arrears',
        'residential_status' => 'Mortgage',
        'employment_type' => 'Self Employed - Sole Trader',
        'credit_history' => 'No Infringements',
        'business_income_verification_method' => 'Self Declaration',
        'has_credit_score' => false,
        'credit_score_range' => 0,
        'asset_type' => $assetType->value,
        'sub_asset_type' => $subAssetType?->value,
        'vendor_type' => 'Dealer',
        'vehicle_condition' => 'New',
        'vehicle_year' => 2025,
        'requested_broker_fee' => 990.0,
        'requested_writing_rate' => 0.0,
        'customer_discount_rate' => 0.0,
        'brokerage_amount' => 0.0,
        'term_current_employment' => 0,
        'previous_bankrupt' => 'No',
        'property_owner' => 'Yes',
        'abn_registered_term' => 3.3822620194683,
        'gst_registered_term' => 3.3822620194722,
        'gap_between_jobs' => 0,
        'deposit' => 500,
        'vehicle_purchase_price' => 80000.0,
        'payout_amount' => 0.0,
        'trade_in_amount' => 0.0,
        'client_age' => 2025,
        'use_defaults' => 'No',
        'asset_broker' => 'No',
        'electric_vehicle' => 'No',
    ]));

    expect($financeOneCommercial->isPlusProduct())->toBe($expected);
})->with([
    'Motor Vehicle' => [AssetType::MotorVehicle, null, true],
    'Heavy Vehicles' => [AssetType::HeavyVehicles, null, true],
    'Yellow Goods' => [AssetType::YellowGoods, null, true],
    'Agricultural Machinery' => [AssetType::AgriculturalMachinery, null, true],
    'Other Equipment Material Handling' => [AssetType::OtherEquipment, AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc, true],
    'Other Equipment Medical Equipment' => [AssetType::OtherEquipment, AssetTypeOtherEquipment::MedicalEquipment, false],
    'Leisure Goods' => [AssetType::LeisureGoods, null, false],
]);
