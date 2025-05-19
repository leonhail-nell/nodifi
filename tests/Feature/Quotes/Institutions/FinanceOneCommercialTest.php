<?php

declare(strict_types=1);

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\FinanceOneCommercial;
use App\Quotes\Institutions\FinanceOneCommercial\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(FinanceOneCommercial::class, function (
) {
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
        ])->toArray(), [
            'monthly_account_fee' => 27,
            'max_age_eot_if_silver' => 25,
            'vehicle_age' => 0,
        ]);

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
});
