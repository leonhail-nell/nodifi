<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AssetsType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AssetType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class AssetTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_asset_type()
    {
        $this->assertMatchesXmlSnapshot(AssetType::make([
            'UniqueID' => 'abc123',
            'assetType' => Enum\Asset\AssetType::Vehicle,
            'description' => 'this is a test',
            'value' => 60000,
        ])->toXml());
    }

    /** @test */
    public function it_correctly_maps_nested_ownership()
    {
        $this->assertMatchesXmlSnapshot(AssetType::make([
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
        ])->toXml());
    }

    /** @test */
    public function it_maps_an_applications_assets()
    {
        $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

        $dto = AssetsType::fromApplication($application);

        $this->assertCount(5, $dto->asset);

        $this->assertValidUlid($dto->asset[0]->UniqueID);
        $this->assertSame(Enum\Asset\AssetType::CashInvestments, $dto->asset[0]->assetType);
        $this->assertSame('Business savings', $dto->asset[0]->description);
        $this->assertEquals(Money::make(15_000), $dto->asset[0]->value);
        $this->assertCount(1, $dto->asset[0]->ownership->percentOwned);
        $this->assertSame(100.0, $dto->asset[0]->ownership->percentOwned[0]->percent);
        $this->assertSame(
            ModelStore::get($application->assets[0]->businesses->first()),
            $dto->asset[0]->ownership->percentOwned[0]->reference
        );

        $this->assertValidUlid($dto->asset[1]->UniqueID);
        $this->assertSame(Enum\Asset\AssetType::Vehicle, $dto->asset[1]->assetType);
        $this->assertSame('2018 Ford Ranger', $dto->asset[1]->description);
        $this->assertEquals(Money::make(33_500), $dto->asset[1]->value);
        $this->assertCount(1, $dto->asset[1]->ownership->percentOwned);
        $this->assertSame(100.0, $dto->asset[1]->ownership->percentOwned[0]->percent);
        $this->assertSame(
            ModelStore::get($application->assets[1]->businesses->first()),
            $dto->asset[1]->ownership->percentOwned[0]->reference
        );

        $this->assertValidUlid($dto->asset[2]->UniqueID);
        $this->assertSame(Enum\Asset\AssetType::Vehicle, $dto->asset[2]->assetType);
        $this->assertSame('2021 Custom Trailer', $dto->asset[2]->description);
        $this->assertEquals(Money::make(10_000), $dto->asset[2]->value);
        $this->assertCount(1, $dto->asset[2]->ownership->percentOwned);
        $this->assertSame(100.0, $dto->asset[2]->ownership->percentOwned[0]->percent);
        $this->assertSame(
            ModelStore::get($application->assets[2]->businesses->first()),
            $dto->asset[2]->ownership->percentOwned[0]->reference
        );
    }
}
