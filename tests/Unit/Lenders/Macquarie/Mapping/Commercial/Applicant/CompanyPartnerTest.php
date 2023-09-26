<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\CompanyPartner;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class CompanyPartnerTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_should_return_trust_beneficiaries(): void
    {
        $company = CompanyPartner::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertNotEmpty($company['beneficiaries'][0]);
    }

    /** @test */
    public function it_returns_primary_person_as_beneficiaries(): void
    {
        $company = CompanyPartner::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertSame($company['beneficiaries'][0]['name'], $this->application->getPrimaryPerson()->lender->macquarie->name);
    }
}
