<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class OtherCommitmentTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider repaymentFrequencyProvider
     */
    public function it_calculates_monthly_payment_frequency(
        string $frequency,
        float $amount,
        float $monthly,
    ): void {
        $repayment = new OtherCommitment([
            '@Frequency' => $frequency,
            '@Amount' => $amount,
        ]);

        $this->assertSame($monthly, $repayment->toMonthly());
    }

    /**
     * @test
     *
     * @dataProvider accommodationExpenseProvider
     */
    public function it_identifies_accommodation_expenses(string $category, bool $isAccommodation): void
    {
        $repayment = new OtherCommitment([
            '@Category' => $category,
        ]);

        $this->assertSame($isAccommodation, $repayment->isAccommodation());
    }

    public static function repaymentFrequencyProvider(): iterable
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

    public static function accommodationExpenseProvider(): iterable
    {
        yield 'Rent' => ['Rent', true];
        yield 'Board' => ['Board', true];
        yield 'Child Maintenance' => ['Child Maintenance', false];
    }
}
