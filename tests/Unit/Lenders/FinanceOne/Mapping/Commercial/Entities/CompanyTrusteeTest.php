<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\CompanyTrustee;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class CompanyTrusteeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_company_trustee()
    {
        $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $companyTrustee,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_the_company_credit_history()
    {
        $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

        $this->assertNotNull($companyTrustee->creditHistory->details);
        $this->assertSame('A brief history', $companyTrustee->creditHistory->details);
    }

    /** @test */
    public function it_set_the_address_to_object()
    {
        $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

        $this->assertNotNull($companyTrustee->entity->address);
        $this->assertIsObject($companyTrustee->entity->address);
    }

    /** @test */
    public function it_set_the_reference_to_object()
    {
        $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

        $this->assertNotNull($companyTrustee->entity->accountant);
        $this->assertIsObject($companyTrustee->entity->accountant);
    }
}
