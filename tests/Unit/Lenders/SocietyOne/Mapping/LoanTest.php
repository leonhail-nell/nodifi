<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Loan;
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
final class LoanTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_correct_sets_loan_repayment_frequency(
        string $frequency,
    ): void {

        $this->application->loan->update([
            'requested_payment_frequency' => (string) Frequency::$frequency(),
        ]);

        $loan = Loan::fromModel($this->application->loan);

        $this->assertInstanceOf(RepaymentFrequency::class, $loan->repaymentFrequency);
        EnumAssertions::assertSameEnum(RepaymentFrequency::$frequency(), $loan->repaymentFrequency);
    }

    public function frequencyProvider(): array
    {
        return [
            'Fortnightly' => ['fortnightly'],
            'Monthly' => ['monthly'],
        ];
    }
}
