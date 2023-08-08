<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Quote;
use App\Lenders\Integrations\SocietyOne\Enum\RepaymentFrequency;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-SocietyOne
 * @group Lenders-SocietyOne-Mapping
 */
final class QuoteTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_correct_sets_quote_repayment_frequency(
        string $frequency,
    ): void {

        $this->application->loan->update([
            'requested_payment_frequency' => (string) Frequency::$frequency(),
        ]);

        $quote = Quote::fromModel($this->application->loan, 'test-application-id');

        $this->assertInstanceOf(RepaymentFrequency::class, $quote->repaymentFrequency);
        EnumAssertions::assertSameEnum(RepaymentFrequency::$frequency(), $quote->repaymentFrequency);
    }

    public function frequencyProvider(): array
    {
        return [
            'Fortnightly' => ['fortnightly'],
            'Monthly' => ['monthly'],
        ];
    }

    /** @test */
    public function it_correctly_maps_the_quote()
    {
        $this->assertMatchesJsonSnapshot(Quote::fromModel($this->application->loan, 'test-quote-id')->toArray());
    }

    /**
     * @test
     *
     * @dataProvider applicationTargetProvider
     */
    public function it_set_the_amount_correctly(
        ?string $target,
        int $amount
    ): void {

        $this->application->forceFill([
            'target' => $target,
        ])->save();

        $this->application->loan->update([
            'requested_required_loan_amount' => 5000,
            'actual_required_loan_amount' => 21000,
        ]);

        $this->assertEquals(
            Money::make($amount),
            Quote::fromModel($this->application->loan, 'test-quote-id')->amount
        );
    }

    public function applicationTargetProvider(): array
    {
        return [
            'Assister' => ['Assister', 21000],
            'Lender' => ['Lender', 5000],
            'Null' => [null, 5000],
        ];
    }
}
