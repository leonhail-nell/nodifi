<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class NonRealEstateAssetTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_non_real_estate_asset()
    {
        $asset = new NonRealEstateAsset($this->fixture('non-real-estate-asset'));

        Assert::assertArraySubset([
            'kind_id' => '10-4',
            'asset_description' => 'Financial Asset - Cash',
            'asset_value' => 10000.00,
            'description_other' => null,
            'ownership' => [
                'Family_5163105' => 100.00,
            ],
            'financial_institution' => 'Other',
            'other_institution' => null,
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_an_other_non_real_estate_asset()
    {
        $asset = new NonRealEstateAsset($this->fixture('other-non-real-estate-asset'));

        Assert::assertArraySubset([
            'kind_id' => '10-26',
            'asset_description' => 'Other - Other',
            'asset_value' => 150.00,
            'description_other' => 'Vaccum',
            'ownership' => [
                'Family_5163105' => 100.00,
            ],
        ], $asset->toNodifi());
    }
}
