<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\DriversLicenceType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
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
class DriversLicenceTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_drivers_licence()
    {
        $dto = DriversLicenceType::fromPerson(Person::factory()->make([
            'drivers_licence_number' => '012345678',
            'drivers_licence_state' => (string) State::southAustralia(),
            'drivers_licence_expiry' => Date::parse('2033-12-31'),
        ]));

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame('012345678', $dto->driversLicenceNumber);
        $this->assertSame(Enum\State::SA, $dto->state);
        $this->assertTrue(Date::parse('2033-12-31')->equalTo($dto->expiryDate));

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_drivers_licence()
    {
        $dto = DriversLicenceType::fromPerson(Person::factory()->make([
            'drivers_licence_number' => '012345678',
            'drivers_licence_state' => (string) State::southAustralia(),
            'drivers_licence_expiry' => Date::parse('2033-12-31'),
        ]));

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('012345678', $dto['DriversLicenceNumber']);
            $this->assertSame('SA', $dto['State']);
            $this->assertSame('31/12/2033', $dto['ExpiryDate']);
        });
    }
}
