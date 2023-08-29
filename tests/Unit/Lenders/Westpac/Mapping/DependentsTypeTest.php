<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\DependentsType;
use App\Models\Application\Person;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class DependentsTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_dependents()
    {
        $dto = DependentsType::fromPerson(Person::factory()->make([
            'number_of_dependants' => 2,
            'age_of_dependants' => '2,4',
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertEquals(2, $dto->numberOfDependents);
        $this->assertCount(2, $dto->dependentList->dependent);
        $this->assertSame(2, $dto->dependentList->dependent[0]->age);
        $this->assertSame(4, $dto->dependentList->dependent[1]->age);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_dependents()
    {
        $dto = DependentsType::fromPerson(Person::factory()->make([
            'number_of_dependants' => 2,
            'age_of_dependants' => '2,4',
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame(2, $dto['NumberOfDependents']);
            $this->assertCount(2, $dto['DependentList']['Dependent']);
            $this->assertSame(2, $dto['DependentList']['Dependent'][0]['Age']);
            $this->assertSame(4, $dto['DependentList']['Dependent'][1]['Age']);
        });
    }

    /** @test */
    public function it_correctly_maps_dependents_when_there_are_none()
    {
        $dto = DependentsType::fromPerson(Person::factory()->make([
            'number_of_dependants' => null,
            'age_of_dependants' => null,
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertEquals(0, $dto->numberOfDependents);
        $this->assertNull($dto->dependentList);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_dependents_where_there_are_none()
    {
        $dto = DependentsType::fromPerson(Person::factory()->make([
            'number_of_dependants' => null,
            'age_of_dependants' => null,
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame(0, $dto['NumberOfDependents']);
            $this->assertArrayNotHasKey('DependentList', $dto);
        });
    }
}
