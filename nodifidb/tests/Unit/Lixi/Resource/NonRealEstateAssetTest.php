<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment;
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
     * @dataProvider repaymentFrequencyProvider
     */
    public function it_calculates_monthly_repayment_frequency(
        string $frequency,
        float $amount,
        float $monthly
    ) {
        $repayment = new Repayment([
            '@RepaymentFrequency' => $frequency,
            '@RepaymentAmount' => $amount,
        ]);

        $this->assertSame($monthly, $repayment->toMonthly());
    }

    public function repaymentFrequencyProvider(): iterable
    {
        yield 'Daily' => ['Daily', 5.00, 152.08];
        yield 'Fortnightly' => ['Fortnightly', 2500.00, 5416.67];
        yield 'Half Yearly' => ['Half Yearly', 6.00, 1.00];
        yield 'Monthly' => ['Monthly', 12.00, 12.00];
        yield 'One Off' => ['One Off', 1200.00, 100.00];
        yield 'Quarterly' => ['Quarterly', 30.00, 10.00];
        yield 'Seasonal' => ['Seasonal', 120.00, 10.00];
        yield 'Weekly' => ['Weekly', 500, 2166.67];
        yield 'Yearly' => ['Yearly', 120.00, 10.00];
    }
}
