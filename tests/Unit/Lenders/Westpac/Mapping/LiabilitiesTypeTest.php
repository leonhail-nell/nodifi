<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilitiesType;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class LiabilitiesTypeTest extends TenantedTestCase
{
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_liabilities()
    {
        $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

        $dto = LiabilitiesType::fromApplication($application);

        $this->assertValidUlid($dto->UniqueID);
        $this->assertValidUlid($dto->liability[0]->UniqueID);
        $this->assertValidUlid($dto->liability[1]->UniqueID);
        $this->assertValidUlid($dto->liability[2]->UniqueID);

        $this->assertCount(3, $dto->liability);
    }
}
