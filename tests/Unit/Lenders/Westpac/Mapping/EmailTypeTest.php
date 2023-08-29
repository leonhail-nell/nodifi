<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\EmailType;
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
class EmailTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_email()
    {
        $dto = EmailType::fromPerson(Person::factory()->make([
            'email' => 'john.doe@nodifi.test',
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame('john.doe@nodifi.test', $dto->emailAddress);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_email()
    {
        $dto = EmailType::fromPerson(Person::factory()->make([
            'email' => 'john.doe@nodifi.test',
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('john.doe@nodifi.test', $dto['EmailAddress']);
        });
    }
}
