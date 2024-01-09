<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Enum\LiabilityType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
use Illuminate\Testing\Assert;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class LiabilityTest extends Mapping
{
    /** @test */
    public function it_calculates_the_monthly_repayment_amount(): void
    {
        $liability = new Liability([
            'Repayment' => [
                [
                    '@RepaymentAmount' => (float) (500 * 12) / 365,
                    '@RepaymentFrequency' => 'Daily',
                ],
                [
                    '@RepaymentAmount' => (float) (5000 * 12) / 26,
                    '@RepaymentFrequency' => 'Fortnightly',
                ],
                [
                    '@RepaymentAmount' => (float) (2500 * 12) / 52,
                    '@RepaymentFrequency' => 'Weekly',
                ],
                [
                    '@RepaymentAmount' => (float) (1000 * 12) / 4,
                    '@RepaymentFrequency' => 'Quarterly',
                ],
            ],
        ]);

        $this->assertSame(9000.00, $liability->monthlyRepaymentAmount());
    }

    /** @test */
    public function it_ignores_non_controlling_owners(): void
    {
        $liability = new Liability([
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
        ], $liability->ownership($liability->percentOwned->owner)->toArray());
    }

    /**
     * @test
     *
     * @dataProvider liabilityTypeProvider
     */
    public function it_correctly_identifies_the_liability_amount(LiabilityType $type, string $field): void
    {
        $liability = new Liability([
            '@Type' => $type->value,
            '@CreditLimit' => 1000.00,
        ]);

        Assert::assertArraySubset([
            $field => 1000.00,
        ], $liability->toNodifi());
    }

    /** @test */
    public function it_identifies_a_secured_mortgage_liability(): void
    {
        $liability = new Liability($this->fixture('secured-liability'));

        $this->assertTrue($liability->isSecuredMortgage());
    }

    public static function liabilityTypeProvider(): iterable
    {
        yield 'Credit Card' => [LiabilityType::creditCard(), 'credit_limit'];
        yield 'Line of Credit' => [LiabilityType::lineOfCredit(), 'credit_limit'];
        yield 'Overdraft' => [LiabilityType::overdraft(), 'credit_limit'];
        yield 'Store Card' => [LiabilityType::storeCard(), 'credit_limit'];
        yield 'Bridging Finance' => [LiabilityType::bridgingFinance(), 'amount_financed'];
        yield 'Hire Purchase' => [LiabilityType::hirePurchase(), 'amount_financed'];
        yield 'Lease' => [LiabilityType::lease(), 'amount_financed'];
        yield 'Personal Loan' => [LiabilityType::personalLoan(), 'amount_financed'];
    }
}
