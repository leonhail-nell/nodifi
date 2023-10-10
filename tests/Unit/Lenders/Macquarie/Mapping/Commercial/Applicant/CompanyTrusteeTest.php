<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\CompanyTrustee;
use App\Nodifi\Enum\Values\ApplicationType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class CompanyTrusteeTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_trust_applicant(): void
    {
        $this->assertMatchesJsonSnapshot(CompanyTrustee::fromBusiness($this->application->businesses->first->isTrust())->toArray());
    }

    /** @test */
    public function it_returns_beneficiaries_and_company_trusteee(): void
    {
        $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertNotEmpty($company['beneficiaries'][0]);
        $this->assertNotEmpty($company['company_trustee']);
    }

    /** @test */
    public function it_returns_company_trustee_if_application_is_commercial_trust_company_trustee(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::commercialTrustCompanyTrustee(),
        ])->save();

        $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertEquals(ApplicationType::commercialTrustCompanyTrustee()->value, $this->application->calculation->application_type);
        $this->assertNotEmpty($company['company_trustee']);
        $this->assertArrayNotHasKey('individual_trustee', $company);
    }

    /** @test */
    public function it_should_return_correct_digit_count_for_accountant_phone(): void
    {
        $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertEquals(10, strlen($company['company_trustee'][0]['accountant_contact_phone']));
    }

    /** @test */
    public function it_returns_primary_person_as_beneficiaries(): void
    {
        $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertSame($company['beneficiaries'][0]['name'], $this->application->getPrimaryPerson()->lender->macquarie->name);
    }
}
