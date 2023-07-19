<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\FinancialStatement;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialExpense;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use App\Nodifi\Enum\Values\ApplicationType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class FinancialExpenseTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_expenses(): void
    {
        $this->assertMatchesJsonSnapshot(FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray());
    }

    /** @test */
    public function it_returns_monthly_rent_if_applicant_is_renting(): void
    {
        $this->application->getPrimaryPerson()->occupancies->first->isCurrent()->update([
            'residential_situation' => 'Renter - Agent',
            'residential_category' => 'Renting',
        ]);

        $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertNotSame('0.00', $financialExpense['monthly_rent_board']);
    }

    /** @test */
    public function it_returns_zero_if_occupancy_is_owned(): void
    {
        $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame('0.00', $financialExpense['monthly_rent_board']);
    }

    /** @test */
    public function it_returns_true_if_nbs_and_has_expense(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ])->save();

        $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertTrue($financialExpense['spouse_no_additional_expense_flag']);
    }

    /** @test */
    public function it_correctly_returns_value_of_lender_specific_field(): void
    {
        $this->application->getPrimaryPerson()->expenses->filter->isLivingExpenses()->first()->update([
            'lender' => [
                'macquarie' => [
                    'householdReason' => (string) HouseholdReason::seniorCitizen(),
                ],
            ],
        ]);

        $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame(HouseholdReason::seniorCitizen(), $financialExpense['household_reason']);
    }
}
