<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\SocietyOne;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class SocietyOneLookupTest extends WisrLookupTest
{
    protected function calculator(): string
    {
        return SocietyOne::class;
    }
}
