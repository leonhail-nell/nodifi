<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyTypeType;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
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
class CompanyTypeTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_company_type()
    {
        $dto = CompanyTypeType::fromBusiness($business = Business::first());

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame(CompanyTypeName::PtyLtd, $dto->companyTypeName);
    }

    /** @test */
    public function it_correctly_serialises_company_applicant()
    {
        $dto = tap(CompanyTypeType::fromBusiness($business = Business::first()), function (CompanyTypeType $dto) {
            $dto = $dto->toArray();

            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('PtyLtd', $dto['CompanyTypeName']);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }
}
