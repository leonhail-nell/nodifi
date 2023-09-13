<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\PersonNameType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class PersonNameTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_person_name()
    {
        $dto = PersonNameType::fromPerson(tap(Person::factory()->make([
            'first_name' => 'LeBron',
            'other_first_name' => null,
            'middle_name' => 'Raymone',
            'other_middle_name' => null,
            'last_name' => 'James',
            'other_last_name' => null,
            'gender' => (string) Gender::male(),
        ]), fn (Person $person) => $person->setRelation('application', Application::make(['guid' => 'testing']))));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame(Enum\PersonName\Title::Mr, $dto->title);
        $this->assertSame('LeBron', $dto->firstName);
        $this->assertSame('Raymone', $dto->middleName);
        $this->assertSame('James', $dto->surname);
        $this->assertNull($dto->otherTitle);
        $this->assertSame('NIL', $dto->otherName);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_person_name()
    {
        $dto = PersonNameType::fromPerson(tap(Person::factory()->make([
            'first_name' => 'LeBron',
            'other_first_name' => null,
            'middle_name' => 'Raymone',
            'other_middle_name' => null,
            'last_name' => 'James',
            'other_last_name' => null,
            'gender' => (string) Gender::male(),
        ]), fn (Person $person) => $person->setRelation('application', Application::make(['guid' => 'testing']))));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('LeBron', $dto['FirstName']);
            $this->assertSame('Raymone', $dto['MiddleName']);
            $this->assertSame('James', $dto['Surname']);
            $this->assertSame('Mr', $dto['Title']);
            $this->assertSame('NIL', $dto['OtherName']);
        });
    }

    /** @test */
    public function it_correctly_maps_person_name_with_other_name()
    {
        $dto = PersonNameType::fromPerson(Person::factory()->make([
            'first_name' => 'Kobe',
            'other_first_name' => 'The',
            'middle_name' => 'Bean',
            'other_middle_name' => 'Black',
            'last_name' => 'Bryant',
            'other_last_name' => 'Mamba',
            'gender' => (string) Gender::male(),
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame(Enum\PersonName\Title::Mr, $dto->title);
        $this->assertSame('Kobe', $dto->firstName);
        $this->assertSame('Bean', $dto->middleName);
        $this->assertSame('Bryant', $dto->surname);
        $this->assertNull($dto->otherTitle);
        $this->assertSame('The Black Mamba', $dto->otherName);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_person_name_with_other_name()
    {
        $dto = PersonNameType::fromPerson(Person::factory()->make([
            'id' => 24,
            'first_name' => 'Kobe',
            'other_first_name' => 'The',
            'middle_name' => 'Bean',
            'other_middle_name' => 'Black',
            'last_name' => 'Bryant',
            'other_last_name' => 'Mamba',
            'gender' => (string) Gender::male(),
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('Kobe', $dto['FirstName']);
            $this->assertSame('Bean', $dto['MiddleName']);
            $this->assertSame('Bryant', $dto['Surname']);
            $this->assertSame('The Black Mamba', $dto['OtherName']);
            $this->assertSame('Mr', $dto['Title']);
        });
    }

    /** @test */
    public function it_strips_extraneous_space_from_other_name()
    {
        $dto = PersonNameType::fromPerson(Person::factory()->make([
            'other_first_name' => 'Black',
            'other_middle_name' => null,
            'other_last_name' => 'Mamba',
        ]));

        $this->assertSame('Black Mamba', $dto->otherName);
    }
}
