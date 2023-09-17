<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\TrustApplicantType;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyTrusteeApplicantWithAnIndustrialBendingMachine;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class TrustApplicantTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_trust_applicant_with_company_trustee()
    {
        $this->seedScenario(CompanyTrusteeApplicantWithAnIndustrialBendingMachine::class, LenderSlug::Capital);

        $dto = TrustApplicantType::fromBusiness($business = Business::first());

        $this->assertSame(ModelStore::get($business), $dto->UniqueID);
        $this->assertSame(ApplicantRole::Borrower, $dto->applicantRole);
        $this->assertSame(ApplicantType::Trust, $dto->applicantType);

        $this->assertSame('The Trustee for Tank Inspection and Maintenance Services Unit Trust', $dto->trustName);
        $this->assertSame('53464863211', $dto->companyNumber->ABN);
        $this->assertNull($dto->companyNumber->ACN);
        $this->assertSame('Tanklogix', $dto->companyName->companyFullName);

        $this->assertSame('terrill.homenick@nodifi.test', $dto->contactDetails->email->emailAddress);
        $this->assertSame('61', $dto->contactDetails->workPhone->countryCode);
        $this->assertSame('07', $dto->contactDetails->workPhone->areaCode);
        $this->assertSame('25730627', $dto->contactDetails->workPhone->phoneNumber);

        $this->assertSame('61', $dto->contactDetails->mobilePhone->countryCode);
        $this->assertSame('431336493', $dto->contactDetails->mobilePhone->phoneNumber);

        $this->assertSame('Director', $dto->contactJobPosition);
        $this->assertSame('Terrill Homenick', $dto->contactName);

        $this->assertSame(YesNo::Yes, $dto->hasAssetsLiabilities);
        $this->assertSame(YesNo::No, $dto->hasFinancialAnalysis);
        $this->assertSame(YesNo::Yes, $dto->primaryApplicant);

        $this->assertSame('water tank manufacturing', $dto->natureOfBusiness);
        $this->assertSame(YesNo::No, $dto->ApraRegulated);
        $this->assertSame(
            ModelStore::get(Business::firstWhere('acn_number', '627554947')),
            $dto->trustees->trustee[0]->references->reference[0]
        );

        $this->assertSame(YesNo::No, $dto->verification->businessCustomer);
    }
}
