<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\FinancialStatement;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;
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
final class FinancialStatementTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_individual_applicant(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $financialStatement = FinancialStatement::fromModel($this->application->getPrimaryPerson())->toArray();
        $this->assertNotNull($financialStatement['financial_expense']);
        $this->assertNotNull($financialStatement['financial_income']);
        $this->assertNotNull($financialStatement['financial_assets']);
        $this->assertNotNull($financialStatement['financial_liabilities']);
        $this->assertMatchesJsonSnapshot($financialStatement);
    }

    /** @test */
    public function it_returns_financial_income_only_if_non_primary_applicant(): void
    {
        $financialStatement = FinancialStatement::fromModel($this->application->people->filter->isNonPrimaryApplicant()->first())->toArray();

        $this->assertNotNull($financialStatement['financial_income']);
        $this->assertNull($financialStatement['financial_expense']);
        $this->assertNull($financialStatement['financial_assets']);
        $this->assertNull($financialStatement['financial_liabilities']);
    }
}
