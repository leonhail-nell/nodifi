<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Company;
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
final class CompanyTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_company(): void
    {
        $this->assertMatchesJsonSnapshot(Company::fromBusiness($this->application->primaryBusiness())->toArray());
    }

    /** @test */
    public function it_can_have_beneficial_owners(): void
    {
        $company = Company::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertArrayHasKey('beneficial_owners', $company);
    }

    /** @test */
    public function it_can_have_business_persons(): void
    {
        $company = Company::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertArrayHasKey('business_persons', $company);
    }

    /** @test */
    public function it_should_return_is_proprietary_company_as_yes_or_no(): void
    {
        $company = Company::fromBusiness($this->application->primaryBusiness());

        $this->assertInstanceOf(YesNo::class, $company->isProprietaryCompany);
    }
}
