<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LoansType;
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
class LoansTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_financed_goods()
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $dto = LoansType::fromApplication($application);

        $this->assertCount(1, $dto->loan);
        $this->assertSame(ModelStore::get($application->loan), $dto->loan[0]->UniqueID);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }
}
