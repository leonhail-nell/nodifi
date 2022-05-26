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
            'kind_id' => '10-16',
            'address_id' => 'Address_6460338',
            'liability_kind' => '13-21',
            'expense_kind' => '11-6',
            'asset_description' => 'Owner Primary',
            'asset_value' => 2000000.00,
            'description_other' => 'Owns',
            'ownership' => [
                'Family_5163095' => 100.00,
            ],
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
            'liability_kind' => '13-20',
            'expense_kind' => '11-30',
        ], $asset->toNodifi());
    }
}
