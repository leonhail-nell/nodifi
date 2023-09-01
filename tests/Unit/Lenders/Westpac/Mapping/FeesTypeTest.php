<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class FeesTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /**
     * @test
     *
     * @dataProvider feeTypeProvider
     */
    public function it_correctly_maps_fee_type(Enum\FeesType $type, string $method)
    {
        /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType */
        $dto = FeesType::$method(100);

        $this->assertSame($type, $dto->feesType);
        $this->assertEquals(Money::make(100), $dto->amount);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_handles_a_null_fee_value()
    {
        $this->assertEquals(Money::make(0), FeesType::ofType(Enum\FeesType::EstablishmentFee, null)->amount);
    }

    public function feeTypeProvider(): array
    {
        return [
            'Establishment fee' => [Enum\FeesType::EstablishmentFee, 'establishmentFee'],
        ];
    }
}
