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
final class IndividualTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_individual_applicant(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertArrayHasKey('employment', $individualApplicant);
        $this->assertArrayHasKey('financial_statement', $individualApplicant);
        $this->assertMatchesJsonSnapshot($individualApplicant);
    }

    /** @test */
    public function it_returns_correct_individual_application_type(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame($individualApplicant['individual_applicant_type'], ApplicantType::individual()->value);
    }

    /** @test */
    public function it_has_zero_values_for_spouse_income(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame('0.00', $individualApplicant['financial_statement']['financial_income']['spouse_gross_income']);
        $this->assertSame('0.00', $individualApplicant['financial_statement']['financial_income']['spouse_net_income']);
    }
}
