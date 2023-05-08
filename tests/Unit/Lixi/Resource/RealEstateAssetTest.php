<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class RealEstateAssetTest extends TestCase
{
    /** @test */
    public function it_identifies_the_net_monthly_rental_income(): void
    {
        $asset = new RealEstateAsset([
            'RentalIncome' => [
                [
                    '@RentalAmount' => 500.00,
                    '@Frequency' => 'Weekly',
                ],
                [
                    '@RentalAmount' => 500.00,
                    '@Frequency' => 'Monthly',
                ],
            ],
        ]);

        $this->assertSame(2666.67, $asset->monthlyIncome());
    }

    /** @test */
    public function it_ignores_non_controlling_owners(): void
    {
        $asset = new RealEstateAsset([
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

        $this->assertSame([
            'ABC_123' => 75.00,
            'DEF_456' => 25.00,
        ], $asset->ownership($asset->percentOwned->owner)->toArray());
    }
}
