<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\FirstMac;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class FirstMacLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return FirstMac::class;
    }
}
