<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AssetsType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AssetType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps asset type', function () {
    expect(AssetType::make([
        'UniqueID' => 'abc123',
        'assetType' => Enum\Asset\AssetType::Vehicle,
        'description' => 'this is a test',
        'value' => 60000,
    ])->toXml())->toMatchSnapshot();
});

it('correctly maps nested ownership', function () {
    expect(AssetType::make([
        'UniqueID' => 'asset1',
        'assetType' => Enum\Asset\AssetType::RealEstate,
        'description' => 'This is our home',
        'value' => 1000000,
        'ownership' => [
            'UniqueID' => 'ownership1',
            'percentOwned' => [
                [
                    'UniqueID' => 'owner1',
                    'reference' => 'person1',
                    'percent' => 70.00,
                ],
                [
                    'UniqueID' => 'owner2',
                    'reference' => 'person2',
                    'percent' => 30.00,
                ],
            ],
        ],
    ])->toXml())->toMatchSnapshot();
});

it('maps an applications assets', function () {
    $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $dto = AssetsType::fromApplication($application);

    expect($dto->asset)->toHaveCount(5);

    $this->assertValidUlid($dto->asset[0]->UniqueID);
    expect($dto->asset[0]->assetType)->toBe(Enum\Asset\AssetType::CashInvestments);
    expect($dto->asset[0]->description)->toBe('Business savings');
    expect($dto->asset[0]->value)->toEqual(Money::make(15_000));
    expect($dto->asset[0]->ownership->percentOwned)->toHaveCount(1);
    expect($dto->asset[0]->ownership->percentOwned[0]->percent)->toBe(100.0);
    expect($dto->asset[0]->ownership->percentOwned[0]->reference)->toBe(ModelStore::get($application->assets[0]->businesses->first()));

    $this->assertValidUlid($dto->asset[1]->UniqueID);
    expect($dto->asset[1]->assetType)->toBe(Enum\Asset\AssetType::Vehicle);
    expect($dto->asset[1]->description)->toBe('2018 Ford Ranger');
    expect($dto->asset[1]->value)->toEqual(Money::make(33_500));
    expect($dto->asset[1]->ownership->percentOwned)->toHaveCount(1);
    expect($dto->asset[1]->ownership->percentOwned[0]->percent)->toBe(100.0);
    expect($dto->asset[1]->ownership->percentOwned[0]->reference)->toBe(ModelStore::get($application->assets[1]->businesses->first()));

    $this->assertValidUlid($dto->asset[2]->UniqueID);
    expect($dto->asset[2]->assetType)->toBe(Enum\Asset\AssetType::Vehicle);
    expect($dto->asset[2]->description)->toBe('2021 Custom Trailer');
    expect($dto->asset[2]->value)->toEqual(Money::make(10_000));
    expect($dto->asset[2]->ownership->percentOwned)->toHaveCount(1);
    expect($dto->asset[2]->ownership->percentOwned[0]->percent)->toBe(100.0);
    expect($dto->asset[2]->ownership->percentOwned[0]->reference)->toBe(ModelStore::get($application->assets[2]->businesses->first()));
});
