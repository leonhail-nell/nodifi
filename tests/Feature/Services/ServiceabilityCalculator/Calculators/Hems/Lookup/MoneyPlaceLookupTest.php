<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\MoneyPlace;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class MoneyPlaceLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return MoneyPlace::class;
    }
}
