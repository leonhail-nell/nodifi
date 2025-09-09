<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\FirstMac;
use PHPUnit\Framework\Attributes\Group;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class FirstMacLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return FirstMac::class;
    }
}
