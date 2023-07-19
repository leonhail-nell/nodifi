<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class JointApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_each_joint_individual_applicant(): void
    {
        $jointApplicants = collect($this->application->people->reject->isNonBorrower())->map(function ($person) {
            return IndividualApplicant::fromPerson($person)->toArray();
        });

        $this->assertMatchesJsonSnapshot($jointApplicants);
    }

    /** @test */
    public function it_returns_financial_income_only_if_non_primary_applicant(): void
    {
        collect($this->application->people->reject->isNonBorrower())->map(function ($person) {

            $applicant = IndividualApplicant::fromPerson($person)->toArray();

            if ($person->isNonPrimaryApplicant()) {
                $this->assertNotNull($applicant['financial_statement']['financial_income']);
                $this->assertNull($applicant['financial_statement']['financial_expense']);
                $this->assertNull($applicant['financial_statement']['financial_assets']);
                $this->assertNull($applicant['financial_statement']['financial_liabilities']);
            } else {
                $this->assertNotNull($applicant['financial_statement']['financial_income']);
                $this->assertNotNull($applicant['financial_statement']['financial_expense']);
                $this->assertNotNull($applicant['financial_statement']['financial_assets']);
                $this->assertNotNull($applicant['financial_statement']['financial_liabilities']);
            }

            return $applicant;
        });
    }

    /** @test */
    public function it_returns_correct_individual_applicant_type(): void
    {
        collect($this->application->people->reject->isNonBorrower())->map(function ($person) {

            $applicant = IndividualApplicant::fromPerson($person)->toArray();

            $this->assertSame($applicant['individual_applicant_type'], ApplicantType::individual()->value);

            return $applicant;
        });
    }

}
