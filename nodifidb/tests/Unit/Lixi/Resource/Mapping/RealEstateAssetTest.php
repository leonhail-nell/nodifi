<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class RealEstateAssetTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_real_estate_asset()
    {
        $asset = new RealEstateAsset($this->fixture('real-estate-asset'));

        Assert::assertArraySubset([
            'address_id' => 'Address_6460338',
            'kind_id' => '10-16',
            'asset_description' => 'Owner Primary',
            'asset_value' => 2000000.00,
            'description_other' => 'Owns',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_an_investment_real_estate_asset()
    {
        $asset = new RealEstateAsset([
            '@PrimaryPurpose' => 'Investment',
            '@Occupancy' => 'Owner Secondary',
        ]);

        Assert::assertArraySubset([
            'kind_id' => '10-14',
        ], $asset->toNodifi());
    }
}
