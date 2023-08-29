<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\MaritalStatusType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\MaritalStatus;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class MaritalStatusTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;
    /** @test */
    public function it_correctly_maps_marital_status()
    {
        $dto = MaritalStatusType::fromPerson(Person::factory()->make([
            'marital_status' => (string) MaritalStatus::married(),
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertEquals(Enum\MaritalStatus\MaritalStatusName::Married, $dto->maritalStatusName);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_marital_status()
    {
        $dto = MaritalStatusType::fromPerson(Person::factory()->make([
            'marital_status' => (string) MaritalStatus::married(),
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('Married', $dto['MaritalStatusName']);
        });
    }
}
