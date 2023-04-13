<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Plenti;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookupTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class PlentiLookupTest extends HemsLookupTest
{
    protected function calculator(): string
    {
        return Plenti::class;
    }

    public function hemsLookupProvider(): iterable
    {
        // ACT
        // Single
        yield 'Single, 0 dependants, ACT' => [1, 0, 'Single', 'ACT', 1374.15];
        yield 'Single, 1 dependant, ACT' => [1, 1, 'Single', 'ACT', 1690.10];
        yield 'Single, 2 dependants, ACT' => [1, 2, 'Single', 'ACT', 2094.21];
        yield 'Single, 3 dependants, ACT' => [1, 3, 'Single', 'ACT', 2228.05];
        yield 'Single, 4 dependants, ACT' => [1, 4, 'Single', 'ACT', 2228.05];

        // Partnered
        yield 'Partnered, 0 dependants, ACT' => [2, 0, 'Partnered', 'ACT', 2528.60];
        yield 'Partnered, 1 dependant, ACT' => [2, 1, 'Partnered', 'ACT', 3120.32];
        yield 'Partnered, 2 dependants, ACT' => [2, 2, 'Partnered', 'ACT', 3712.69];
        yield 'Partnered, 3 dependants, ACT' => [2, 3, 'Partnered', 'ACT', 3886.89];
        yield 'Partnered, 4 dependants, ACT' => [2, 4, 'Partnered', 'ACT', 3886.89];

        // NSW
        // Single
        yield 'Single, 0 dependants, NSW' => [1, 0, 'Single', 'NSW', 1314.27];
        yield 'Single, 1 dependant, NSW' => [1, 1, 'Single', 'NSW', 1630.20];
        yield 'Single, 2 dependants, NSW' => [1, 2, 'Single', 'NSW', 2034.03];
        yield 'Single, 3 dependants, NSW' => [1, 3, 'Single', 'NSW', 2167.98];
        yield 'Single, 4 dependants, NSW' => [1, 4, 'Single', 'NSW', 2167.98];

        // Partnered
        yield 'Partnered, 0 dependants, NSW' => [2, 0, 'Partnered', 'NSW', 2468.53];
        yield 'Partnered, 1 dependant, NSW' => [2, 1, 'Partnered', 'NSW', 3060.36];
        yield 'Partnered, 2 dependants, NSW' => [2, 2, 'Partnered', 'NSW', 3652.66];
        yield 'Partnered, 3 dependants, NSW' => [2, 3, 'Partnered', 'NSW', 3827.30];
        yield 'Partnered, 4 dependants, NSW' => [2, 4, 'Partnered', 'NSW', 3827.30];

        // NT
        // Single
        yield 'Single, 0 dependants, NT' => [1, 0, 'Single', 'NT', 1306.21];
        yield 'Single, 1 dependant, NT' => [1, 1, 'Single', 'NT', 1622.13];
        yield 'Single, 2 dependants, NT' => [1, 2, 'Single', 'NT', 2025.93];
        yield 'Single, 3 dependants, NT' => [1, 3, 'Single', 'NT', 2159.89];
        yield 'Single, 4 dependants, NT' => [1, 4, 'Single', 'NT', 2159.89];

        // Partnered
        yield 'Partnered, 0 dependants, NT' => [2, 0, 'Partnered', 'NT', 2460.44];
        yield 'Partnered, 1 dependant, NT' => [2, 1, 'Partnered', 'NT', 3052.29];
        yield 'Partnered, 2 dependants, NT' => [2, 2, 'Partnered', 'NT', 3644.58];
        yield 'Partnered, 3 dependants, NT' => [2, 3, 'Partnered', 'NT', 3819.28];
        yield 'Partnered, 4 dependants, NT' => [2, 4, 'Partnered', 'NT', 3819.28];

        // QLD
        // Single
        yield 'Single, 0 dependants, QLD' => [1, 0, 'Single', 'QLD', 1306.21];
        yield 'Single, 1 dependant, QLD' => [1, 1, 'Single', 'QLD', 1622.13];
        yield 'Single, 2 dependants, QLD' => [1, 2, 'Single', 'QLD', 2025.93];
        yield 'Single, 3 dependants, QLD' => [1, 3, 'Single', 'QLD', 2159.89];
        yield 'Single, 4 dependants, QLD' => [1, 4, 'Single', 'QLD', 2159.89];

        // Partnered
        yield 'Partnered, 0 dependants, QLD' => [2, 0, 'Partnered', 'QLD', 2460.44];
        yield 'Partnered, 1 dependant, QLD' => [2, 1, 'Partnered', 'QLD', 3052.29];
        yield 'Partnered, 2 dependants, QLD' => [2, 2, 'Partnered', 'QLD', 3644.58];
        yield 'Partnered, 3 dependants, QLD' => [2, 3, 'Partnered', 'QLD', 3819.28];
        yield 'Partnered, 4 dependants, QLD' => [2, 4, 'Partnered', 'QLD', 3819.28];

        // SA
        // Single
        yield 'Single, 0 dependants, SA' => [1, 0, 'Single', 'SA', 1192.05];
        yield 'Single, 1 dependant, SA' => [1, 1, 'Single', 'SA', 1507.93];
        yield 'Single, 2 dependants, SA' => [1, 2, 'Single', 'SA', 1911.19];
        yield 'Single, 3 dependants, SA' => [1, 3, 'Single', 'SA', 2045.38];
        yield 'Single, 4 dependants, SA' => [1, 4, 'Single', 'SA', 2045.38];

        // Partnered
        yield 'Partnered, 0 dependants, SA' => [2, 0, 'Partnered', 'SA', 2345.92];
        yield 'Partnered, 1 dependant, SA' => [2, 1, 'Partnered', 'SA', 2937.99];
        yield 'Partnered, 2 dependants, SA' => [2, 2, 'Partnered', 'SA', 3530.13];
        yield 'Partnered, 3 dependants, SA' => [2, 3, 'Partnered', 'SA', 3705.69];
        yield 'Partnered, 4 dependants, SA' => [2, 4, 'Partnered', 'SA', 3705.69];

        // TAS
        // Single
        yield 'Single, 0 dependants, TAS' => [1, 0, 'Single', 'TAS', 1336.68];
        yield 'Single, 1 dependant, TAS' => [1, 1, 'Single', 'TAS', 1652.62];
        yield 'Single, 2 dependants, TAS' => [1, 2, 'Single', 'TAS', 2056.56];
        yield 'Single, 3 dependants, TAS' => [1, 3, 'Single', 'TAS', 2190.46];
        yield 'Single, 4 dependants, TAS' => [1, 4, 'Single', 'TAS', 2190.46];

        // Partnered
        yield 'Partnered, 0 dependants, TAS' => [2, 0, 'Partnered', 'TAS', 2491.01];
        yield 'Partnered, 1 dependant, TAS' => [2, 1, 'Partnered', 'TAS', 3082.81];
        yield 'Partnered, 2 dependants, TAS' => [2, 2, 'Partnered', 'TAS', 3675.13];
        yield 'Partnered, 3 dependants, TAS' => [2, 3, 'Partnered', 'TAS', 3849.61];
        yield 'Partnered, 4 dependants, TAS' => [2, 4, 'Partnered', 'TAS', 3849.61];

        // VIC
        // Single
        yield 'Single, 0 dependants, VIC' => [1, 0, 'Single', 'VIC', 1226.54];
        yield 'Single, 1 dependant, VIC' => [1, 1, 'Single', 'VIC', 1542.43];
        yield 'Single, 2 dependants, VIC' => [1, 2, 'Single', 'VIC', 1945.86];
        yield 'Single, 3 dependants, VIC' => [1, 3, 'Single', 'VIC', 2079.98];
        yield 'Single, 4 dependants, VIC' => [1, 4, 'Single', 'VIC', 2079.98];

        // Partnered
        yield 'Partnered, 0 dependants, VIC' => [2, 0, 'Partnered', 'VIC', 2380.52];
        yield 'Partnered, 1 dependant, VIC' => [2, 1, 'Partnered', 'VIC', 2972.52];
        yield 'Partnered, 2 dependants, VIC' => [2, 2, 'Partnered', 'VIC', 3564.70];
        yield 'Partnered, 3 dependants, VIC' => [2, 3, 'Partnered', 'VIC', 3740.01];
        yield 'Partnered, 4 dependants, VIC' => [2, 4, 'Partnered', 'VIC', 3740.01];

        // WA
        // Single
        yield 'Single, 0 dependants, WA' => [1, 0, 'Single', 'WA', 1313.14];
        yield 'Single, 1 dependant, WA' => [1, 1, 'Single', 'WA', 1629.07];
        yield 'Single, 2 dependants, WA' => [1, 2, 'Single', 'WA', 2032.90];
        yield 'Single, 3 dependants, WA' => [1, 3, 'Single', 'WA', 2166.85];
        yield 'Single, 4 dependants, WA' => [1, 4, 'Single', 'WA', 2166.85];

        // Partnered
        yield 'Partnered, 0 dependants, WA' => [2, 0, 'Partnered', 'WA', 2467.40];
        yield 'Partnered, 1 dependant, WA' => [2, 1, 'Partnered', 'WA', 3059.24];
        yield 'Partnered, 2 dependants, WA' => [2, 2, 'Partnered', 'WA', 3651.53];
        yield 'Partnered, 3 dependants, WA' => [2, 3, 'Partnered', 'WA', 3826.18];
        yield 'Partnered, 4 dependants, WA' => [2, 4, 'Partnered', 'WA', 3826.18];
    }
}
