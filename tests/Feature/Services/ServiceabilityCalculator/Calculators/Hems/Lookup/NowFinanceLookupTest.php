<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\NowFinance;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class NowFinanceLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return NowFinance::class;
    }
}
