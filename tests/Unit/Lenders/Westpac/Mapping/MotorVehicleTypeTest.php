<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\MotorVehicleType;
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
class MotorVehicleTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_motor_vehicle()
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $dto = MotorVehicleType::fromPurchase($application->purchases->first());

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }
}
