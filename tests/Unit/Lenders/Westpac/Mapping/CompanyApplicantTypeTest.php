<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class CompanyApplicantTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_company_applicant()
    {
        $dto = CompanyApplicantType::fromBusiness($business = Business::first());

        $this->assertSame(ModelStore::get($business), $dto->UniqueID);
        $this->assertSame(ApplicantRole::Borrower, $dto->applicantRole);
        $this->assertSame(ApplicantType::Company, $dto->applicantType);
        $this->assertSame(YesNo::No, $dto->hasAssetsLiabilities);
        $this->assertSame(YesNo::No, $dto->hasFinancialAnalysis);
        $this->assertSame(YesNo::No, $dto->ApraRegulated);
        $this->assertSame('John Scenarioone', $dto->contactName);
        $this->assertSame('Director', $dto->contactJobPosition);

        $this->assertSame(CompanyTypeName::PtyLtd, $dto->company->companyTypeName);

        $this->assertValidUlid($dto->verification->UniqueID);
        $this->assertSame(YesNo::No, $dto->verification->businessCustomer);
    }

    /** @test */
    public function it_correctly_serialises_company_applicant()
    {
        $dto = tap(CompanyApplicantType::fromBusiness($business = Business::first()), function (CompanyApplicantType $dto) use ($business) {
            $dto = $dto->toArray();

            $this->assertSame(ModelStore::get($business), $dto['_attributes']['UniqueID']);
            $this->assertSame('Borrower', $dto['ApplicantRole']);
            $this->assertSame('Company', $dto['ApplicantType']);
            $this->assertSame('PtyLtd', $dto['Company']['CompanyTypeName']);
            $this->assertSame('1/2/2015', $dto['ContactDetails']['Addresses']['Address'][0]['StartAndEndDates']['StartDate']);
            $this->assertSame('Yes', $dto['ContactDetails']['Addresses']['Address'][0]['StartAndEndDates']['CurrentDate']);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }
}
