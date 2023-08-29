<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\FixedPhoneType;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class FixedPhoneTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_phone_number()
    {
        $dto = FixedPhoneType::fromPhone('0880000001');

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame('61', $dto->countryCode);
        $this->assertSame('08', $dto->areaCode);
        $this->assertSame('80000001', $dto->phoneNumber);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_phone_number()
    {
        $dto = FixedPhoneType::fromPhone('0880000001');

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('61', $dto['CountryCode']);
            $this->assertSame('08', $dto['AreaCode']);
            $this->assertSame('80000001', $dto['PhoneNumber']);
        });
    }
}
