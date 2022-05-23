<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use PHPUnit\Framework\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class NonRealEstateAssetTest extends TestCase
{
    /** @test */
    public function it_can_identify_asset_ownership()
    {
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

        $this->assertSame([
            'ABC_123' => 75.00,
            'DEF_456' => 15.00,
            'GHI_789' => 7.00,
            'JKL_012' => 3.00,
        ], $asset->assetOwnership()->toArray());
    }

    /**
     * @test
     * @dataProvider assetTypeProvider
     */
    public function it_can_identify_the_correct_asset_element(string $type)
    {
        $type = NonRealEstateAssetType::from($type);

        $asset = new NonRealEstateAsset([
            'type' => $type->value,
            $type->element() => [],
        ]);

        $this->assertInstanceOf(AssetDescriptor::class, $asset->asset());
    }

    public function assetTypeProvider(): array
    {
        $types = [];

        foreach (NonRealEstateAssetType::cases() as $type) {
            $types[$type->value] = [$type->label];
        }

        return $types;
    }
}
