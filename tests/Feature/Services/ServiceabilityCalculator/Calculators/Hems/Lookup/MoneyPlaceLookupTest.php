<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\MoneyPlace;
use PHPUnit\Framework\Attributes\Group;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class MoneyPlaceLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return MoneyPlace::class;
    }
}
