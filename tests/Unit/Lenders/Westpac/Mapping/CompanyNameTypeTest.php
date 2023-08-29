<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Models\Application\Business;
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
class CompanyNameTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_company_name()
    {
        $dto = CompanyApplicantType::fromBusiness(Business::first());

        $this->assertValidUlid($dto->companyName->UniqueID);
        $this->assertSame("John's Construction", $dto->companyName->businessName);
        $this->assertSame('John Smiths Construction', $dto->companyName->companyFullName);
    }

    /** @test */
    public function it_correctly_serialises_company_name()
    {
        /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType */
        $dto = tap(CompanyApplicantType::fromBusiness(Business::first()), function (CompanyApplicantType $dto) {
            $dto = $dto->toArray();

            $this->assertValidUlid($dto['CompanyName']['_attributes']['UniqueID']);
            $this->assertSame("John's Construction", $dto['CompanyName']['BusinessName']);
            $this->assertSame('John Smiths Construction', $dto['CompanyName']['CompanyFullName']);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->companyName->toArray())
        );
    }
}
