<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualTrustee;
use App\Lenders\Integrations\Macquarie\Enum\TrustType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class IndividualTrusteeTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_trust_applicant(): void
    {
        $this->assertMatchesJsonSnapshot(IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray());
    }

    /** @test */
    public function it_returns_individual_trustee_object(): void
    {
        $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertNotEmpty($company['individual_trustee']);
    }

    /** @test */
    public function it_correctly_returns_value_of_lender_specific_field(): void
    {
        $this->application->primaryBusiness()->update([
            'lender' => [
                'macquarie' => [
                    'organisationType' => TrustType::tradingTrust(),
                ],
            ],
        ]);

        $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertSame(TrustType::tradingTrust()->value, $company['organisation_type']);
    }

    /** @test */
    public function it_does_not_return_company_trustee(): void
    {
        $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertArrayNotHasKey('company_trustee', $company);
    }

    /** @test */
    public function it_should_return_trust_beneficiaries(): void
    {
        $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertNotEmpty($company['beneficiaries'][0]);
    }

    /** @test */
    public function it_returns_primary_person_as_beneficiaries(): void
    {
        $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertSame($company['beneficiaries'][0]['name'], $this->application->getPrimaryPerson()->lender->macquarie->name);
    }
}
