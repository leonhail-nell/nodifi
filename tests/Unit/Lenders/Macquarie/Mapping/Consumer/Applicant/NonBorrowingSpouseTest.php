<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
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
final class NonBorrowingSpouseTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_nbs_application(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ])->save();

        $this->application->people->filter->isSecondaryApplicant()->first()->delete();

        $nbsApplicants = collect($this->application->people()->get())->map(function ($person) {
            return IndividualApplicant::fromPerson($person)->toArray();
        });

        $this->assertMatchesJsonSnapshot($nbsApplicants);
    }

    /** @test */
    public function it_returns_financial_income_only_if_non_primary_applicant(): void
    {
        collect($this->application->people->reject->isSecondaryApplicant())->map(function ($person) {

            $applicant = IndividualApplicant::fromPerson($person)->toArray();

            if ($person->isNonBorrower()) {
                $this->assertNotEmpty($applicant['financial_statement']['financial_income']);
                $this->assertEmpty($applicant['financial_statement']['financial_expense']);
                $this->assertEmpty($applicant['financial_statement']['financial_assets']);
                $this->assertEmpty($applicant['financial_statement']['financial_liabilities']);
            } else {
                $this->assertNotEmpty($applicant['financial_statement']['financial_income']);
                $this->assertNotEmpty($applicant['financial_statement']['financial_expense']);
                $this->assertNotEmpty($applicant['financial_statement']['financial_assets']);
                $this->assertNotEmpty($applicant['financial_statement']['financial_liabilities']);
            }

            return $applicant;
        });
    }

    /** @test */
    public function it_returns_correct_individual_applicant_type(): void
    {
        collect($this->application->people->reject->isSecondaryApplicant())->map(function ($person) {

            $applicant = IndividualApplicant::fromPerson($person)->toArray();

            if ($person->isNonBorrower()) {
                $this->assertSame($applicant['individual_applicant_type'], ApplicantType::nonBorrowerSpouse()->value);
            } else {
                $this->assertSame($applicant['individual_applicant_type'], ApplicantType::individual()->value);
            }

            return $applicant;
        });
    }

}
