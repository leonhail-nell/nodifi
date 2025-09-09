<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\SocietyOne;
use PHPUnit\Framework\Attributes\Group;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class SocietyOneLookupTest extends WisrLookupTest
{
    protected function calculator(): string
    {
        return SocietyOne::class;
    }
}
