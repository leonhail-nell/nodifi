<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Quote;
use App\Lenders\Integrations\SocietyOne\Enum\RepaymentFrequency;
use App\Nodifi\Enum\Values\Frequency;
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
}
