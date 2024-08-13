<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('can identify asset ownership', function () {
    $asset = new NonRealEstateAsset([
        'PercentOwned' => [
            'Owner' => [
                [
                    '@Percent' => 75.00,
                    '@x_Party' => 'ABC_123',
                ],
                [
                    '@Percent' => 15.00,
                    '@x_Party' => 'DEF_456',
                ],
                [
                    '@Percent' => 7.00,
                    '@x_Party' => 'GHI_789',
                ],
                [
                    '@Percent' => 3.00,
                    '@x_Party' => 'JKL_012',
                ],
            ],
        ],
    ]);

    expect($asset->ownership($asset->percentOwned->owner)->toArray())->toBe([
        'ABC_123' => 75.00,
        'DEF_456' => 15.00,
        'GHI_789' => 7.00,
        'JKL_012' => 3.00,
    ]);
});

it('ignores non controlling owners', function () {
    $asset = new NonRealEstateAsset([
        'PercentOwned' => [
            'Owner' => [
                [
                    '@Percent' => 75.00,
                    '@x_Party' => 'ABC_123',
                ],
                [
                    '@Percent' => 25.00,
                    '@x_Party' => 'DEF_456',
                ],
                [
                    '@Percent' => 0.00,
                    '@x_Party' => 'GHI_789',
                ],
            ],
        ],
    ]);

    expect($asset->ownership($asset->percentOwned->owner)->toArray())->toBe([
        'ABC_123' => 75.00,
        'DEF_456' => 25.00,
    ]);
});

it('correctly identifies the financial institution', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Financial Asset',
        'FinancialAsset' => [
            '@Description' => 'This is the description',
            '@Type' => 'Savings Account',
            'AccountNumber' => [
                '@FinancialInstitution' => 'Westpac Bank',
                '@OtherFIName' => '',
            ],
        ],
    ]);

    Assert::assertArraySubset([
        'financial_institution' => 'Westpac Bank',
        'other_institution' => null,
    ], $asset->toNodifi());
});

it('correctly identifies the other financial institution', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Financial Asset',
        'FinancialAsset' => [
            '@Description' => 'This is the description',
            '@Type' => 'Savings Account',
            'AccountNumber' => [
                '@FinancialInstitution' => 'Other',
                '@OtherFIName' => 'Adelaide Bank',
            ],
        ],
    ]);

    Assert::assertArraySubset([
        'financial_institution' => 'Other',
        'other_institution' => 'Adelaide Bank',
    ], $asset->toNodifi());
});

it('correctly identifies bank account details', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Financial Asset',
        'FinancialAsset' => [
            '@Description' => 'Commonwealth Bank of Australia',
            '@Type' => 'Savings Account',
            'AccountNumber' => [
                '@AccountName' => 'Savings',
                '@AccountNumber' => '987654321',
                '@BSB' => '123456',
                '@FinancialInstitution' => 'Other',
                '@OtherFIName' => 'Commonwealth Bank of Australia',
            ],
        ],
    ]);

    Assert::assertArraySubset([
        'financial_institution' => 'Other',
        'other_institution' => 'Commonwealth Bank of Australia',
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '123456',
    ], $asset->toNodifi());
});

it('correctly identifies motor vehicle details', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
            '@Type' => 'Car',
            '@Make' => 'Tesla',
            '@Model' => 'Model 3',
            '@Year' => '2022',
            '@Variant' => 'Long Range',
        ],
    ]);

    Assert::assertArraySubset([
        'kind_id' => '10-33',
        'make' => 'Tesla',
        'model' => 'Model 3 Long Range',
        'year_of_manufacture' => '2022',
    ], $asset->toNodifi());
});

it('correctly identifies tools of trade details', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Tools of Trade',
        'ToolsOfTrade' => [
            '@Type' => 'Camera',
            '@Make' => 'Sony',
            '@Model' => 'A6400',
        ],
    ]);

    Assert::assertArraySubset([
        'kind_id' => '10-31',
        'make' => 'Sony',
        'model' => 'A6400',
    ], $asset->toNodifi());
});

it('correctly identifies other asset details', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Other',
        'OtherAsset' => [
            '@Type' => 'Home Contents',
            '@Description' => 'Everything I own',
        ],
    ]);

    Assert::assertArraySubset([
        'kind_id' => '10-6',
        'asset_description' => 'Everything I own',
        'description_other' => 'Everything I own',
    ], $asset->toNodifi());
});

it('can identify the correct asset element', function (string $type) {
    $type = NonRealEstateAssetType::from($type);

    $asset = new NonRealEstateAsset([
        'type' => $type->value,
        $type->element() => [],
    ]);

    expect($asset->asset())->toBeInstanceOf(AssetDescriptor::class);
})->with('assetTypeProvider');

it('handles asset type not set', function () {
    $asset = new NonRealEstateAsset();

    expect($asset->asset())->toBeNull();
});

it('handles asset value', function () {
    $asset = new NonRealEstateAsset([
        'EstimatedValue' => [
            '@Value' => 100.00,
        ],
    ]);

    expect($asset->estimatedValue())->toBe(100.00);
});

it('handles asset value not set', function () {
    $asset = new NonRealEstateAsset();

    expect($asset->estimatedValue())->toBeNull();

    $asset = new NonRealEstateAsset([
        'EsimatedValue' => [
            '@Value' => '',
        ],
    ]);

    expect($asset->estimatedValue())->toBeNull();
});

it('correctly identifies a bike asset', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
            '@Description' => '2022 Harley (Bike)',
            '@Type' => 'Car',
        ],
    ]);

    expect($asset->isMotorcycle())->toBeTrue();

    Assert::assertArraySubset([
        'kind_id' => '10-44',
    ], $asset->toNodifi());
});

it('correctly resolves the kind for motorcycle', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
            '@Type' => 'Motorcycle',
        ],
    ]);

    expect($asset->resolveKind())->toBe('10-44');
});

it('correctly resolves the kind for lixi motorcycle', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
            '@Type' => 'Car',
            '@Description' => 'Not really a (Bike)',
        ],
    ]);

    expect($asset->resolveKind())->toBe('10-44');
});

it('correctly resolves a car', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
            '@Type' => 'Car',
            '@Description' => 'Tesla Model 3 Long Range (2022)',
        ],
    ]);

    expect($asset->resolveKind())->toBe('10-33');
});

it('resolve kind when not set', function () {
    $asset = new NonRealEstateAsset([
        '@Type' => 'Motor Vehicle and Transport',
        'MotorVehicle' => [
        ],
    ]);

    expect($asset->resolveKind())->toBeNull();
});

dataset('assetTypeProvider', function () {
    foreach (NonRealEstateAssetType::toArray() as $label => $value) {
        yield $value => [$label];
    }
});
