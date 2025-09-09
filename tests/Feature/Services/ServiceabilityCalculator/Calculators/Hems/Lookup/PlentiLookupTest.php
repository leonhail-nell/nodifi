<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Plenti;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookup;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class PlentiLookupTest extends HemsLookup
{
    public static function hemsLookupProvider(): iterable
    {
        // ACT
        // Single

        yield 'Single, 0 dependants, ACT' => [1, 0, 'Single', 'ACT', 1619.00];

        yield 'Single, 1 dependant, ACT' => [1, 1, 'Single', 'ACT',  2168.00];

        yield 'Single, 2 dependants, ACT' => [1, 2, 'Single', 'ACT', 2624.00];

        yield 'Single, 3 dependants, ACT' => [1, 3, 'Single', 'ACT', 3154.00];

        yield 'Single, 4 dependants, ACT' => [1, 4, 'Single', 'ACT', 3154.00];

        // Partnered
        yield 'Partnered, 0 dependants, ACT' => [2, 0, 'Partnered', 'ACT', 3202.00];

        yield 'Partnered, 1 dependant, ACT' => [2, 1, 'Partnered', 'ACT',  4129.00];

        yield 'Partnered, 2 dependants, ACT' => [2, 2, 'Partnered', 'ACT', 4468.00];

        yield 'Partnered, 3 dependants, ACT' => [2, 3, 'Partnered', 'ACT', 4711.00];

        yield 'Partnered, 4 dependants, ACT' => [2, 4, 'Partnered', 'ACT', 4711.00];

        // NSW
        // Single
        yield 'Single, 0 dependants, NSW' => [1, 0, 'Single', 'NSW', 1401.00];

        yield 'Single, 1 dependant, NSW' => [1, 1, 'Single', 'NSW', 1952.00];

        yield 'Single, 2 dependants, NSW' => [1, 2, 'Single', 'NSW', 2407.00];

        yield 'Single, 3 dependants, NSW' => [1, 3, 'Single', 'NSW', 2931.00];

        yield 'Single, 4 dependants, NSW' => [1, 4, 'Single', 'NSW', 2931.00];

        // Partnered

        yield 'Partnered, 0 dependants, NSW' => [2, 0, 'Partnered', 'NSW', 2985.00];

        yield 'Partnered, 1 dependant, NSW' => [2, 1, 'Partnered', 'NSW',  3911.00];

        yield 'Partnered, 2 dependants, NSW' => [2, 2, 'Partnered', 'NSW',  4250.00];

        yield 'Partnered, 3 dependants, NSW' => [2, 3, 'Partnered', 'NSW',  4495.00];

        yield 'Partnered, 4 dependants, NSW' => [2, 4, 'Partnered', 'NSW', 4495.00];

        // NT
        // Single
        yield 'Single, 0 dependants, NT' => [1, 0, 'Single', 'NT', 1619.00];

        yield 'Single, 1 dependant, NT' => [1, 1, 'Single', 'NT', 2168.00];

        yield 'Single, 2 dependants, NT' => [1, 2, 'Single', 'NT', 2624.00];

        yield 'Single, 3 dependants, NT' => [1, 3, 'Single', 'NT', 3154.00];

        yield 'Single, 4 dependants, NT' => [1, 4, 'Single', 'NT', 3154.00];

        // Partnered
        yield 'Partnered, 0 dependants, NT' => [2, 0, 'Partnered', 'NT', 3202.00];

        yield 'Partnered, 1 dependant, NT' => [2, 1, 'Partnered', 'NT', 4129.00];

        yield 'Partnered, 2 dependants, NT' => [2, 2, 'Partnered', 'NT', 4468.00];

        yield 'Partnered, 3 dependants, NT' => [2, 3, 'Partnered', 'NT', 4711.00];

        yield 'Partnered, 4 dependants, NT' => [2, 4, 'Partnered', 'NT', 4711.00];

        // QLD
        // Single
        yield 'Single, 0 dependants, QLD' => [1, 0, 'Single', 'QLD', 1389.00];

        yield 'Single, 1 dependant, QLD' => [1, 1, 'Single', 'QLD', 1940.00];

        yield 'Single, 2 dependants, QLD' => [1, 2, 'Single', 'QLD', 2394.00];

        yield 'Single, 3 dependants, QLD' => [1, 3, 'Single', 'QLD', 2918.00];

        yield 'Single, 4 dependants, QLD' => [1, 4, 'Single', 'QLD', 2918.00];

        // Partnered
        yield 'Partnered, 0 dependants, QLD' => [2, 0, 'Partnered', 'QLD', 2973.00];

        yield 'Partnered, 1 dependant, QLD' => [2, 1, 'Partnered', 'QLD', 3898.00];

        yield 'Partnered, 2 dependants, QLD' => [2, 2, 'Partnered', 'QLD', 4238.00];

        yield 'Partnered, 3 dependants, QLD' => [2, 3, 'Partnered', 'QLD', 4483.00];

        yield 'Partnered, 4 dependants, QLD' => [2, 4, 'Partnered', 'QLD', 4483.00];

        // SA
        // Single
        yield 'Single, 0 dependants, SA' => [1, 0, 'Single', 'SA', 1546.00];

        yield 'Single, 1 dependant, SA' => [1, 1, 'Single', 'SA', 2095.00];

        yield 'Single, 2 dependants, SA' => [1, 2, 'Single', 'SA', 2550.00];

        yield 'Single, 3 dependants, SA' => [1, 3, 'Single', 'SA', 3078.00];

        yield 'Single, 4 dependants, SA' => [1, 4, 'Single', 'SA', 3078.00];

        // Partnered
        yield 'Partnered, 0 dependants, SA' => [2, 0, 'Partnered', 'SA', 3129.00];

        yield 'Partnered, 1 dependant, SA' => [2, 1, 'Partnered', 'SA', 4055.00];

        yield 'Partnered, 2 dependants, SA' => [2, 2, 'Partnered', 'SA', 4394.00];

        yield 'Partnered, 3 dependants, SA' => [2, 3, 'Partnered', 'SA', 4638.00];

        yield 'Partnered, 4 dependants, SA' => [2, 4, 'Partnered', 'SA', 4638.00];

        // TAS
        // Single
        yield 'Single, 0 dependants, TAS' => [1, 0, 'Single', 'TAS', 1602.00];

        yield 'Single, 1 dependant, TAS' => [1, 1, 'Single', 'TAS', 2151.00];

        yield 'Single, 2 dependants, TAS' => [1, 2, 'Single', 'TAS', 2607.00];

        yield 'Single, 3 dependants, TAS' => [1, 3, 'Single', 'TAS', 3137.00];

        yield 'Single, 4 dependants, TAS' => [1, 4, 'Single', 'TAS', 3137.00];

        // Partnered
        yield 'Partnered, 0 dependants, TAS' => [2, 0, 'Partnered', 'TAS', 3185.00];

        yield 'Partnered, 1 dependant, TAS' => [2, 1, 'Partnered', 'TAS', 4112.00];

        yield 'Partnered, 2 dependants, TAS' => [2, 2, 'Partnered', 'TAS', 4451.00];

        yield 'Partnered, 3 dependants, TAS' => [2, 3, 'Partnered', 'TAS', 4695.00];

        yield 'Partnered, 4 dependants, TAS' => [2, 4, 'Partnered', 'TAS', 4695.00];

        // VIC
        // Single
        yield 'Single, 0 dependants, VIC' => [1, 0, 'Single', 'VIC', 1505.00];

        yield 'Single, 1 dependant, VIC' => [1, 1, 'Single', 'VIC', 2054.00];

        yield 'Single, 2 dependants, VIC' => [1, 2, 'Single', 'VIC', 2510.00];

        yield 'Single, 3 dependants, VIC' => [1, 3, 'Single', 'VIC', 3037.00];

        yield 'Single, 4 dependants, VIC' => [1, 4, 'Single', 'VIC', 3037.00];

        // Partnered
        yield 'Partnered, 0 dependants, VIC' => [2, 0, 'Partnered', 'VIC', 3088.00];

        yield 'Partnered, 1 dependant, VIC' => [2, 1, 'Partnered', 'VIC', 4014.00];

        yield 'Partnered, 2 dependants, VIC' => [2, 2, 'Partnered', 'VIC', 4353.00];

        yield 'Partnered, 3 dependants, VIC' => [2, 3, 'Partnered', 'VIC', 4598.00];

        yield 'Partnered, 4 dependants, VIC' => [2, 4, 'Partnered', 'VIC', 4598.00];

        // WA
        // Single

        yield 'Single, 0 dependants, WA' => [1, 0, 'Single', 'WA', 1311.00];

        yield 'Single, 1 dependant, WA' => [1, 1, 'Single', 'WA', 1863.00];

        yield 'Single, 2 dependants, WA' => [1, 2, 'Single', 'WA', 2317.00];

        yield 'Single, 3 dependants, WA' => [1, 3, 'Single', 'WA', 2839.00];

        yield 'Single, 4 dependants, WA' => [1, 4, 'Single', 'WA', 2839.00];

        // Partnered
        yield 'Partnered, 0 dependants, WA' => [2, 0, 'Partnered', 'WA', 2896.00];

        yield 'Partnered, 1 dependant, WA' => [2, 1, 'Partnered', 'WA', 3821.00];

        yield 'Partnered, 2 dependants, WA' => [2, 2, 'Partnered', 'WA', 4160.00];

        yield 'Partnered, 3 dependants, WA' => [2, 3, 'Partnered', 'WA', 4405.00];

        yield 'Partnered, 4 dependants, WA' => [2, 4, 'Partnered', 'WA', 4405.00];
    }

    protected function calculator(): string
    {
        return Plenti::class;
    }
}
