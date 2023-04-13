<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Acl;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class AclLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return Acl::class;
    }
}
