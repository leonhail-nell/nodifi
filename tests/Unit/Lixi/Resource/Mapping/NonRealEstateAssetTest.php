<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a non real estate asset', function () {
    $asset = new NonRealEstateAsset($this->fixture('non-real-estate-asset'));

    Assert::assertArraySubset([
        'kind_id' => '10-4',
        'asset_description' => '',
        'asset_value' => 10000.00,
        'ownership' => [
            'Family_5163105' => 100.00,
        ],
        'financial_institution' => 'Other',
        'other_institution' => 'Commonwealth Bank of Australia',
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '666333',
    ], $asset->toNodifi());
});

it('correctly maps commonwealth bank to a financial institution', function () {
    $asset = new NonRealEstateAsset($this->fixture('non-real-estate-asset-cba'));

    Assert::assertArraySubset([
        'kind_id' => '10-4',
        'asset_description' => '',
        'asset_value' => 10000.00,
        'ownership' => [
            'Family_5163105' => 100.00,
        ],
        'financial_institution' => 'CBA',
        'other_institution' => 'Commonwealth Bank',
        'bank_account_name' => 'Other',
        'bank_account_number' => '987654321',
        'bsb_number' => '666333',
    ], $asset->toNodifi());
});

it('correctly maps an other non real estate asset', function () {
    $asset = new NonRealEstateAsset($this->fixture('other-non-real-estate-asset'));

    Assert::assertArraySubset([
        'kind_id' => '10-26',
        'asset_description' => 'Vaccum',
        'asset_value' => 150.00,
        'ownership' => [
            'Family_5163105' => 100.00,
        ],
    ], $asset->toNodifi());
});

it('correctly maps a motor vehicle with balloon, trade in, and payout data', function () {
    $fixture = $this->fixture('package/loan-options-app-cctj0xq1ofa');

    expect(new NonRealEstateAsset(data_get($fixture, 'Package.Content.Application.NonRealEstateAsset.0')))
        ->toSecurity()->toMatchArray([
            'purchase_price' => 50_000,
            'cash_deposit' => 1_000,
            'vendor_type' => 'Private',
            'trade_in_amount' => 1_000,
            'payout_amount' => 1_000,
            'payout_to' => 'Plenti',
        ]);
});
