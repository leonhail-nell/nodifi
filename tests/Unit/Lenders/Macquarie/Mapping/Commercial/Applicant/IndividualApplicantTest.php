<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class IndividualApplicantTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_individual_applicant(): void
    {
        $this->assertMatchesJsonSnapshot(IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray());
    }

    /** @test */
    public function it_should_return_correct_bool_for_bo_flag_if_person_is_beneficial_owner(): void
    {
        $individual = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();
        $isBeneficialOwner = ($this->application->getPrimaryPerson()->first()->isBeneficialOwner()) ? YesNo::yes() : YesNo::no();

        $this->assertSame($individual['bo_flag'], (string) $isBeneficialOwner);
    }

    /** @test */
    public function it_returns_financial_statement(): void
    {
        $company = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertArrayHasKey('financial_statement', $company);
    }

    /** @test */
    public function it_should_not_return_employment_if_not_trustee_or_partner(): void
    {
        $director = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertTrue($this->application->getPrimaryPerson()->isDirector());

        $this->assertArrayNotHasKey('employment', $director);
    }

    /** @test */
    public function it_should_return_employment_if_trustee_or_partner(): void
    {
        $trustee = IndividualApplicant::fromPerson($this->application->people->first->isTrustee())->toArray();
        $partner = IndividualApplicant::fromPerson($this->application->people->first->isPartner())->toArray();

        $this->assertArrayHasKey('employment', $trustee);
        $this->assertArrayHasKey('employment', $partner);
    }
}
