<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\FinancialStatement;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialIncome;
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
final class FinancialIncomeTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_income(): void
    {
        $this->assertMatchesJsonSnapshot(FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray());
    }

    /** @test */
    public function it_returns_spouse_income_for_spouse(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ])->save();

        $financialIncome = FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertNotNull($financialIncome['spouse_gross_income']);
        $this->assertNotNull($financialIncome['spouse_net_income']);
    }

    /** @test */
    public function it_returns_null_spouse_income_for_primary_applicant(): void
    {
        $financialIncome = FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame('0.00', $financialIncome['spouse_gross_income']);
        $this->assertSame('0.00', $financialIncome['spouse_net_income']);
    }
}
