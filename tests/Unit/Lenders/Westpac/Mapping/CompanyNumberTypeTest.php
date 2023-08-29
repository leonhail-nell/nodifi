<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Models\Application\Business;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class CompanyNumberTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_company_number()
    {
        $dto = CompanyApplicantType::fromBusiness(Business::first());

        $this->assertValidUlid($dto->companyNumber->UniqueID);
        $this->assertSame('19619419028', $dto->companyNumber->ABN);
        $this->assertSame('619419028', $dto->companyNumber->ACN);
        $this->assertTrue(Date::parse('2015-02-01')->equalTo($dto->companyNumber->dateABNRegistered));
    }

    /** @test */
    public function it_correctly_serialises_company_name()
    {
        /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType */
        $dto = tap(CompanyApplicantType::fromBusiness(Business::first()), function (CompanyApplicantType $dto) {
            $dto = $dto->toArray();

            $this->assertValidUlid($dto['CompanyNumber']['_attributes']['UniqueID']);
            $this->assertSame('19619419028', $dto['CompanyNumber']['ABN']);
            $this->assertSame('619419028', $dto['CompanyNumber']['ACN']);
            $this->assertSame('1/2/2015', $dto['CompanyNumber']['DateABNRegistered']);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->companyNumber->toArray())
        );
    }
}
