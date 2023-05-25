<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\AssetType;
use App\Lenders\Integrations\Westpac\Enum;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class AssetTypeTest extends TestCase
{
    use MatchesSnapshots;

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
}
