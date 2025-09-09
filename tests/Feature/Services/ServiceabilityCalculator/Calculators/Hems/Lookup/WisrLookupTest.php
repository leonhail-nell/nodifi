<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Wisr;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookup;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class WisrLookupTest extends HemsLookup
{
    public static function hemsLookupProvider(): iterable
    {
        // ACT
        // Single
        yield 'Single, 0 dependants, ACT' => [1, 0, 'Single', 'ACT', 3111.00];

        yield 'Single, 1 dependant, ACT' => [1, 1, 'Single', 'ACT', 3571.00];

        yield 'Single, 2 dependants, ACT' => [1, 2, 'Single', 'ACT', 4026.00];

        yield 'Single, 3 dependants, ACT' => [1, 3, 'Single', 'ACT', 4485.00];

        yield 'Single, 4 dependants, ACT' => [1, 4, 'Single', 'ACT', 4940.00];

        yield 'Single, 5 dependants, ACT' => [1, 5, 'Single', 'ACT', 5399.00];

        yield 'Single, 6 dependants, ACT' => [1, 6, 'Single', 'ACT', 5854.00];

        yield 'Single, 7 dependants, ACT' => [1, 7, 'Single', 'ACT', 6314.00];

        yield 'Single, 8 dependants, ACT' => [1, 8, 'Single', 'ACT', 6769.00];

        yield 'Single, 9 dependants, ACT' => [1, 9, 'Single', 'ACT', 6769.00];

        // Partnered
        yield 'Partnered, 0 dependants, ACT' => [2, 0, 'Partnered', 'ACT', 4212.00];

        yield 'Partnered, 1 dependant, ACT' => [2, 1, 'Partnered', 'ACT', 4572.00];

        yield 'Partnered, 2 dependants, ACT' => [2, 2, 'Partnered', 'ACT', 4875.00];

        yield 'Partnered, 3 dependants, ACT' => [2, 3, 'Partnered', 'ACT', 5139.00];

        yield 'Partnered, 4 dependants, ACT' => [2, 4, 'Partnered', 'ACT', 5404.00];

        yield 'Partnered, 5 dependants, ACT' => [2, 5, 'Partnered', 'ACT', 5668.00];

        yield 'Partnered, 6 dependants, ACT' => [2, 6, 'Partnered', 'ACT', 5932.00];

        yield 'Partnered, 7 dependants, ACT' => [2, 7, 'Partnered', 'ACT', 6197.00];

        yield 'Partnered, 8 dependants, ACT' => [2, 8, 'Partnered', 'ACT', 6461.00];

        yield 'Partnered, 9 dependants, ACT' => [2, 9, 'Partnered', 'ACT', 6461.00];

        // NSW
        // Single
        yield 'Single, 0 dependants, NSW' => [1, 0, 'Single', 'NSW', 2925.00];

        yield 'Single, 1 dependant, NSW' => [1, 1, 'Single', 'NSW', 3380.00];

        yield 'Single, 2 dependants, NSW' => [1, 2, 'Single', 'NSW', 3835.00];

        yield 'Single, 3 dependants, NSW' => [1, 3, 'Single', 'NSW', 4294.00];

        yield 'Single, 4 dependants, NSW' => [1, 4, 'Single', 'NSW', 4749.00];

        yield 'Single, 5 dependants, NSW' => [1, 5, 'Single', 'NSW', 5209.00];

        yield 'Single, 6 dependants, NSW' => [1, 6, 'Single', 'NSW', 5664.00];

        yield 'Single, 7 dependants, NSW' => [1, 7, 'Single', 'NSW', 6123.00];

        yield 'Single, 8 dependants, NSW' => [1, 8, 'Single', 'NSW', 6578.00];

        yield 'Single, 9 dependants, NSW' => [1, 9, 'Single', 'NSW', 6578.00];

        // Partnered
        yield 'Partnered, 0 dependants, NSW' => [2, 0, 'Partnered', 'NSW', 4026.00];

        yield 'Partnered, 1 dependant, NSW' => [2, 1, 'Partnered', 'NSW', 4381.00];

        yield 'Partnered, 2 dependants, NSW' => [2, 2, 'Partnered', 'NSW', 4684.00];

        yield 'Partnered, 3 dependants, NSW' => [2, 3, 'Partnered', 'NSW', 4949.00];

        yield 'Partnered, 4 dependants, NSW' => [2, 4, 'Partnered', 'NSW', 5213.00];

        yield 'Partnered, 5 dependants, NSW' => [2, 5, 'Partnered', 'NSW', 5477.00];

        yield 'Partnered, 6 dependants, NSW' => [2, 6, 'Partnered', 'NSW', 5742.00];

        yield 'Partnered, 7 dependants, NSW' => [2, 7, 'Partnered', 'NSW', 6006.00];

        yield 'Partnered, 8 dependants, NSW' => [2, 8, 'Partnered', 'NSW', 6270.00];

        yield 'Partnered, 9 dependants, NSW' => [2, 9, 'Partnered', 'NSW', 6270.00];

        // NT
        // Single
        yield 'Single, 0 dependants, NT' => [1, 0, 'Single', 'NT', 3111.00];

        yield 'Single, 1 dependant, NT' => [1, 1, 'Single', 'NT', 3571.00];

        yield 'Single, 2 dependants, NT' => [1, 2, 'Single', 'NT', 4026.00];

        yield 'Single, 3 dependants, NT' => [1, 3, 'Single', 'NT', 4485.00];

        yield 'Single, 4 dependants, NT' => [1, 4, 'Single', 'NT', 4940.00];

        yield 'Single, 5 dependants, NT' => [1, 5, 'Single', 'NT', 5399.00];

        yield 'Single, 6 dependants, NT' => [1, 6, 'Single', 'NT', 5854.00];

        yield 'Single, 7 dependants, NT' => [1, 7, 'Single', 'NT', 6314.00];

        yield 'Single, 8 dependants, NT' => [1, 8, 'Single', 'NT', 6769.00];

        yield 'Single, 9 dependants, NT' => [1, 9, 'Single', 'NT', 6769.00];

        // Partnered
        yield 'Partnered, 0 dependants, NT' => [2, 0, 'Partnered', 'NT', 4212.00];

        yield 'Partnered, 1 dependant, NT' => [2, 1, 'Partnered', 'NT', 4572.00];

        yield 'Partnered, 2 dependants, NT' => [2, 2, 'Partnered', 'NT', 4875.00];

        yield 'Partnered, 3 dependants, NT' => [2, 3, 'Partnered', 'NT', 5139.00];

        yield 'Partnered, 4 dependants, NT' => [2, 4, 'Partnered', 'NT', 5404.00];

        yield 'Partnered, 5 dependants, NT' => [2, 5, 'Partnered', 'NT', 5668.00];

        yield 'Partnered, 6 dependants, NT' => [2, 6, 'Partnered', 'NT', 5932.00];

        yield 'Partnered, 7 dependants, NT' => [2, 7, 'Partnered', 'NT', 6197.00];

        yield 'Partnered, 8 dependants, NT' => [2, 8, 'Partnered', 'NT', 6461.00];

        yield 'Partnered, 9 dependants, NT' => [2, 9, 'Partnered', 'NT', 6461.00];

        // QLD
        // Single
        yield 'Single, 0 dependants, QLD' => [1, 0, 'Single', 'QLD', 2873.00];

        yield 'Single, 1 dependant, QLD' => [1, 1, 'Single', 'QLD', 3328.00];

        yield 'Single, 2 dependants, QLD' => [1, 2, 'Single', 'QLD', 3783.00];

        yield 'Single, 3 dependants, QLD' => [1, 3, 'Single', 'QLD', 4242.00];

        yield 'Single, 4 dependants, QLD' => [1, 4, 'Single', 'QLD', 4697.00];

        yield 'Single, 5 dependants, QLD' => [1, 5, 'Single', 'QLD', 5157.00];

        yield 'Single, 6 dependants, QLD' => [1, 6, 'Single', 'QLD', 5612.00];

        yield 'Single, 7 dependants, QLD' => [1, 7, 'Single', 'QLD', 6071.00];

        yield 'Single, 8 dependants, QLD' => [1, 8, 'Single', 'QLD', 6526.00];

        yield 'Single, 9 dependants, QLD' => [1, 9, 'Single', 'QLD', 6526.00];

        // Partnered
        yield 'Partnered, 0 dependants, QLD' => [2, 0, 'Partnered', 'QLD', 3974.00];

        yield 'Partnered, 1 dependant, QLD' => [2, 1, 'Partnered', 'QLD', 4329.00];

        yield 'Partnered, 2 dependants, QLD' => [2, 2, 'Partnered', 'QLD', 4632.00];

        yield 'Partnered, 3 dependants, QLD' => [2, 3, 'Partnered', 'QLD', 4897.00];

        yield 'Partnered, 4 dependants, QLD' => [2, 4, 'Partnered', 'QLD', 5161.00];

        yield 'Partnered, 5 dependants, QLD' => [2, 5, 'Partnered', 'QLD', 5425.00];

        yield 'Partnered, 6 dependants, QLD' => [2, 6, 'Partnered', 'QLD', 5690.00];

        yield 'Partnered, 7 dependants, QLD' => [2, 7, 'Partnered', 'QLD', 5954.00];

        yield 'Partnered, 8 dependants, QLD' => [2, 8, 'Partnered', 'QLD', 6218.00];

        yield 'Partnered, 9 dependants, QLD' => [2, 9, 'Partnered', 'QLD', 6218.00];

        // SA
        // Single
        yield 'Single, 0 dependants, SA' => [1, 0, 'Single', 'SA', 3072.00];

        yield 'Single, 1 dependant, SA' => [1, 1, 'Single', 'SA', 3527.00];

        yield 'Single, 2 dependants, SA' => [1, 2, 'Single', 'SA', 3987.00];

        yield 'Single, 3 dependants, SA' => [1, 3, 'Single', 'SA', 4442.00];

        yield 'Single, 4 dependants, SA' => [1, 4, 'Single', 'SA', 4901.00];

        yield 'Single, 5 dependants, SA' => [1, 5, 'Single', 'SA', 5356.00];

        yield 'Single, 6 dependants, SA' => [1, 6, 'Single', 'SA', 5815.00];

        yield 'Single, 7 dependants, SA' => [1, 7, 'Single', 'SA', 6270.00];

        yield 'Single, 8 dependants, SA' => [1, 8, 'Single', 'SA', 6730.00];

        yield 'Single, 9 dependants, SA' => [1, 9, 'Single', 'SA', 6730.00];

        // Partnered
        yield 'Partnered, 0 dependants, SA' => [2, 0, 'Partnered', 'SA', 4173.00];

        yield 'Partnered, 1 dependant, SA' => [2, 1, 'Partnered', 'SA', 4528.00];

        yield 'Partnered, 2 dependants, SA' => [2, 2, 'Partnered', 'SA', 4832.00];

        yield 'Partnered, 3 dependants, SA' => [2, 3, 'Partnered', 'SA', 5096.00];

        yield 'Partnered, 4 dependants, SA' => [2, 4, 'Partnered', 'SA', 5360.00];

        yield 'Partnered, 5 dependants, SA' => [2, 5, 'Partnered', 'SA', 5625.00];

        yield 'Partnered, 6 dependants, SA' => [2, 6, 'Partnered', 'SA', 5889.00];

        yield 'Partnered, 7 dependants, SA' => [2, 7, 'Partnered', 'SA', 6153.00];

        yield 'Partnered, 8 dependants, SA' => [2, 8, 'Partnered', 'SA', 6418.00];

        yield 'Partnered, 9 dependants, SA' => [2, 9, 'Partnered', 'SA', 6418.00];

        // TAS
        // Single
        yield 'Single, 0 dependants, TAS' => [1, 0, 'Single', 'TAS', 3094.00];

        yield 'Single, 1 dependant, TAS' => [1, 1, 'Single', 'TAS', 3553.00];

        yield 'Single, 2 dependants, TAS' => [1, 2, 'Single', 'TAS', 4013.00];

        yield 'Single, 3 dependants, TAS' => [1, 3, 'Single', 'TAS', 4468.00];

        yield 'Single, 4 dependants, TAS' => [1, 4, 'Single', 'TAS', 4927.00];

        yield 'Single, 5 dependants, TAS' => [1, 5, 'Single', 'TAS', 5382.00];

        yield 'Single, 6 dependants, TAS' => [1, 6, 'Single', 'TAS', 5841.00];

        yield 'Single, 7 dependants, TAS' => [1, 7, 'Single', 'TAS', 6296.00];

        yield 'Single, 8 dependants, TAS' => [1, 8, 'Single', 'TAS', 6756.00];

        yield 'Single, 9 dependants, TAS' => [1, 9, 'Single', 'TAS', 6756.00];

        // Partnered
        yield 'Partnered, 0 dependants, TAS' => [2, 0, 'Partnered', 'TAS', 4199.00];

        yield 'Partnered, 1 dependant, TAS' => [2, 1, 'Partnered', 'TAS', 4554.00];

        yield 'Partnered, 2 dependants, TAS' => [2, 2, 'Partnered', 'TAS', 4858.00];

        yield 'Partnered, 3 dependants, TAS' => [2, 3, 'Partnered', 'TAS', 5122.00];

        yield 'Partnered, 4 dependants, TAS' => [2, 4, 'Partnered', 'TAS', 5386.00];

        yield 'Partnered, 5 dependants, TAS' => [2, 5, 'Partnered', 'TAS', 5651.00];

        yield 'Partnered, 6 dependants, TAS' => [2, 6, 'Partnered', 'TAS', 5915.00];

        yield 'Partnered, 7 dependants, TAS' => [2, 7, 'Partnered', 'TAS', 6179.00];

        yield 'Partnered, 8 dependants, TAS' => [2, 8, 'Partnered', 'TAS', 6444.00];

        yield 'Partnered, 9 dependants, TAS' => [2, 9, 'Partnered', 'TAS', 6444.00];

        // VIC
        // Single
        yield 'Single, 0 dependants, VIC' => [1, 0, 'Single', 'VIC', 3016.00];

        yield 'Single, 1 dependant, VIC' => [1, 1, 'Single', 'VIC', 3471.00];

        yield 'Single, 2 dependants, VIC' => [1, 2, 'Single', 'VIC', 3930.00];

        yield 'Single, 3 dependants, VIC' => [1, 3, 'Single', 'VIC', 4385.00];

        yield 'Single, 4 dependants, VIC' => [1, 4, 'Single', 'VIC', 4845.00];

        yield 'Single, 5 dependants, VIC' => [1, 5, 'Single', 'VIC', 5300.00];

        yield 'Single, 6 dependants, VIC' => [1, 6, 'Single', 'VIC', 5759.00];

        yield 'Single, 7 dependants, VIC' => [1, 7, 'Single', 'VIC', 6218.00];

        yield 'Single, 8 dependants, VIC' => [1, 8, 'Single', 'VIC', 6673.00];

        yield 'Single, 9 dependants, VIC' => [1, 9, 'Single', 'VIC', 6673.00];

        // Partnered
        yield 'Partnered, 0 dependants, VIC' => [2, 0, 'Partnered', 'VIC', 4117.00];

        yield 'Partnered, 1 dependant, VIC' => [2, 1, 'Partnered', 'VIC', 4476.00];

        yield 'Partnered, 2 dependants, VIC' => [2, 2, 'Partnered', 'VIC', 4780.00];

        yield 'Partnered, 3 dependants, VIC' => [2, 3, 'Partnered', 'VIC', 5044.00];

        yield 'Partnered, 4 dependants, VIC' => [2, 4, 'Partnered', 'VIC', 5308.00];

        yield 'Partnered, 5 dependants, VIC' => [2, 5, 'Partnered', 'VIC', 5573.00];

        yield 'Partnered, 6 dependants, VIC' => [2, 6, 'Partnered', 'VIC', 5837.00];

        yield 'Partnered, 7 dependants, VIC' => [2, 7, 'Partnered', 'VIC', 6101.00];

        yield 'Partnered, 8 dependants, VIC' => [2, 8, 'Partnered', 'VIC', 6366.00];

        yield 'Partnered, 9 dependants, VIC' => [2, 9, 'Partnered', 'VIC', 6366.00];

        // WA
        // Single
        yield 'Single, 0 dependants, WA' => [1, 0, 'Single', 'WA', 2799.00];

        yield 'Single, 1 dependant, WA' => [1, 1, 'Single', 'WA', 3254.00];

        yield 'Single, 2 dependants, WA' => [1, 2, 'Single', 'WA', 3709.00];

        yield 'Single, 3 dependants, WA' => [1, 3, 'Single', 'WA', 4169.00];

        yield 'Single, 4 dependants, WA' => [1, 4, 'Single', 'WA', 4624.00];

        yield 'Single, 5 dependants, WA' => [1, 5, 'Single', 'WA', 5083.00];

        yield 'Single, 6 dependants, WA' => [1, 6, 'Single', 'WA', 5538.00];

        yield 'Single, 7 dependants, WA' => [1, 7, 'Single', 'WA', 5997.00];

        yield 'Single, 8 dependants, WA' => [1, 8, 'Single', 'WA', 6452.00];

        yield 'Single, 9 dependants, WA' => [1, 9, 'Single', 'WA', 6452.00];

        // Partnered
        yield 'Partnered, 0 dependants, WA' => [2, 0, 'Partnered', 'WA', 3900.00];

        yield 'Partnered, 1 dependant, WA' => [2, 1, 'Partnered', 'WA', 4260.00];

        yield 'Partnered, 2 dependants, WA' => [2, 2, 'Partnered', 'WA', 4563.00];

        yield 'Partnered, 3 dependants, WA' => [2, 3, 'Partnered', 'WA', 4827.00];

        yield 'Partnered, 4 dependants, WA' => [2, 4, 'Partnered', 'WA', 5092.00];

        yield 'Partnered, 5 dependants, WA' => [2, 5, 'Partnered', 'WA', 5356.00];

        yield 'Partnered, 6 dependants, WA' => [2, 6, 'Partnered', 'WA', 5620.00];

        yield 'Partnered, 7 dependants, WA' => [2, 7, 'Partnered', 'WA', 5885.00];

        yield 'Partnered, 8 dependants, WA' => [2, 8, 'Partnered', 'WA', 6145.00];

        yield 'Partnered, 9 dependants, WA' => [2, 9, 'Partnered', 'WA', 6145.00];
    }

    protected function calculator(): string
    {
        return Wisr::class;
    }
}
