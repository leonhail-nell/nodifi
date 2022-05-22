<?php

namespace Tests\Unit\Lixi\Package\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class LiabilityTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_liability()
    {
        $liability = new Liability($this->fixture('liability'));

        $this->assertSame([
            'to_be_paid_out' => 'No',
            'credit_limit' => null,
            'amount_financed' => null,
            'financial_institution' => 'Adelaide Bank',
            'payment_amount' => 5000.00,
            'payment_frequency' => 'Monthly',
        ], $liability->toNodifi());
    }

    /** @test */
    public function it_calculates_the_monthly_repayment_amount()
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
}
