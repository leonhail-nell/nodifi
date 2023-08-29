<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\MobilePhoneType;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class MobilePhoneTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_mobile_phone()
    {
        $dto = MobilePhoneType::fromPhone('0498765432');

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame('61', $dto->countryCode);
        $this->assertSame('498765432', $dto->phoneNumber);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_mobile_phone()
    {
        $dto = MobilePhoneType::fromPhone('0498765432');

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('61', $dto['CountryCode']);
            $this->assertSame('498765432', $dto['PhoneNumber']);
        });
    }
}
