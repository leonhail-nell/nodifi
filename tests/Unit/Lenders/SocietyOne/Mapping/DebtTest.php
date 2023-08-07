<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Debt;
use App\Lenders\Integrations\SocietyOne\Enum\DebtRepaymentFrequency;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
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
final class DebtTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_correct_sets_dept_repayment_frequency(
        string $frequency,
    ): void {

        $liability = $this->application->getPrimaryPerson()->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create()
        );

        $liability->expenses()->save(
            Expense::factory()->mortgageInvestment()->create([
                'payment_frequency' => (string) Frequency::$frequency(),
            ])
        );

        $debt = Debt::fromModel($liability);

        $this->assertInstanceOf(DebtRepaymentFrequency::class, $debt->repaymentFrequency);
        EnumAssertions::assertSameEnum(DebtRepaymentFrequency::$frequency(), $debt->repaymentFrequency);
    }

    public function frequencyProvider(): array
    {
        return [
            'Weekly' => ['weekly'],
            'Fortnightly' => ['fortnightly'],
            'Monthly' => ['monthly'],
        ];
    }
}
