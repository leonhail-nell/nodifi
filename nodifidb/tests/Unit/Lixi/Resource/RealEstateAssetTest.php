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
    public function it_identifies_the_net_monthly_rental_income()
    {
        $asset = new RealEstateAsset([
            'RentalIncome' => [
                [
                    '@NetRentalAmount' => 500.00,
                    '@NetRentalAmountFrequency' => 'Weekly',
                ],
                [
                    '@NetRentalAmount' => 500.00,
                    '@NetRentalAmountFrequency' => 'Monthly',
                ],
            ],
        ]);

        $this->assertSame(2666.67, $asset->monthlyIncome());
    }
}
