<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Debt;
use App\Lenders\Integrations\SocietyOne\Enum\DebtRepaymentFrequency;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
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

    /**
     * @test
     *
     * @dataProvider debtTypeProvider
     */
    public function it_correctly_sets_financial_institution(
        string $liabilityKind,
        string $expectedDebtType,
        ?string $financialInsitution,
        ?string $expectedFinancialInsitution
    ): void {

        $this->application->getPrimaryPerson()->liabilities()->delete();
        $liability = $this->application->getPrimaryPerson()->liabilities()->save(
            Liability::factory()->create([
                'kind_id' => (string) LiabilityKind::$liabilityKind(),
                'financial_institution' => $financialInsitution,
            ])
        );

        if (is_null($financialInsitution)) {
            $liability->expenses()->save(
                Expense::factory()->otherExpense()->create()
            );
        } else {
            $liability->expenses()->save(
                Expense::factory()->$liabilityKind()->create()
            );
        }

        $debt = Debt::fromModel($liability);

        $this->assertSame($expectedDebtType, (string) $debt->type);
        $this->assertSame($expectedFinancialInsitution, $debt->financialInstitution);
    }

    public function frequencyProvider(): array
    {
        return [
            'Weekly' => ['weekly'],
            'Fortnightly' => ['fortnightly'],
            'Monthly' => ['monthly'],
        ];
    }

    public function debtTypeProvider(): array
    {
        return [
            'Mortgage Investment' => ['mortgageInvestment', 'Mortgage', 'Resimac', 'Resimac'],
            'Credit Card' => ['creditCard', 'Credit Card/Overdraft', 'ANZ', 'ANZ'],
            'Unsecured Personal Loan' => ['unsecuredPersonalLoan', 'Personal loan/Car loan', 'Citi Bank', 'Citi Bank'],
            'Outstanding Taxation' => ['outstandingTaxation', 'Personal loan/Car loan', null, 'Outstanding Taxation'],
            'HECS-HELP' => ['HECSHELP', 'Personal loan/Car loan', null, 'HECS-HELP'],
        ];
    }
}
