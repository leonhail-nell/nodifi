<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Acl;
use PHPUnit\Framework\Attributes\Group;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class AclLookupTest extends MacquarieLookupTest
{
    protected function calculator(): string
    {
        return Acl::class;
    }
}
