<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Wisr;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookupTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class WisrLookupTest extends HemsLookupTest
{
    protected function calculator(): string
    {
        return Wisr::class;
    }

    public function hemsLookupProvider(): iterable
    {
        // ACT
        // Single
        yield 'Single, 0 dependants, ACT' => [1, 0, 'Single', 'ACT', 2866.46];
        yield 'Single, 1 dependant, ACT' => [1, 1, 'Single', 'ACT', 3251.83];
        yield 'Single, 2 dependants, ACT' => [1, 2, 'Single', 'ACT', 3628.54];
        yield 'Single, 3 dependants, ACT' => [1, 3, 'Single', 'ACT', 4078.86];
        yield 'Single, 4 dependants, ACT' => [1, 4, 'Single', 'ACT', 4524.85];
        yield 'Single, 5 dependants, ACT' => [1, 5, 'Single', 'ACT', 4975.17];
        yield 'Single, 6 dependants, ACT' => [1, 6, 'Single', 'ACT', 5425.49];
        yield 'Single, 7 dependants, ACT' => [1, 7, 'Single', 'ACT', 5871.48];
        yield 'Single, 8 dependants, ACT' => [1, 8, 'Single', 'ACT', 6321.80];

        // Partnered
        yield 'Partnered, 0 dependants, ACT' => [2, 0, 'Partnered', 'ACT', 3853.70];
        yield 'Partnered, 1 dependant, ACT' => [2, 1, 'Partnered', 'ACT', 4139.48];
        yield 'Partnered, 2 dependants, ACT' => [2, 2, 'Partnered', 'ACT', 4381.96];
        yield 'Partnered, 3 dependants, ACT' => [2, 3, 'Partnered', 'ACT', 4659.08];
        yield 'Partnered, 4 dependants, ACT' => [2, 4, 'Partnered', 'ACT', 4936.20];
        yield 'Partnered, 5 dependants, ACT' => [2, 5, 'Partnered', 'ACT', 5217.65];
        yield 'Partnered, 6 dependants, ACT' => [2, 6, 'Partnered', 'ACT', 5494.77];
        yield 'Partnered, 7 dependants, ACT' => [2, 7, 'Partnered', 'ACT', 5776.22];
        yield 'Partnered, 8 dependants, ACT' => [2, 8, 'Partnered', 'ACT', 6053.34];

        // NSW
        // Single
        yield 'Single, 0 dependants, NSW' => [1, 0, 'Single', 'NSW', 2827.49];
        yield 'Single, 1 dependant, NSW' => [1, 1, 'Single', 'NSW', 3212.86];
        yield 'Single, 2 dependants, NSW' => [1, 2, 'Single', 'NSW', 3589.57];
        yield 'Single, 3 dependants, NSW' => [1, 3, 'Single', 'NSW', 4035.56];
        yield 'Single, 4 dependants, NSW' => [1, 4, 'Single', 'NSW', 4485.88];
        yield 'Single, 5 dependants, NSW' => [1, 5, 'Single', 'NSW', 4931.87];
        yield 'Single, 6 dependants, NSW' => [1, 6, 'Single', 'NSW', 5382.19];
        yield 'Single, 7 dependants, NSW' => [1, 7, 'Single', 'NSW', 5828.18];
        yield 'Single, 8 dependants, NSW' => [1, 8, 'Single', 'NSW', 6278.50];

        // Partnered
        yield 'Partnered, 0 dependants, NSW' => [2, 0, 'Partnered', 'NSW', 3814.73];
        yield 'Partnered, 1 dependant, NSW' => [2, 1, 'Partnered', 'NSW', 4100.51];
        yield 'Partnered, 2 dependants, NSW' => [2, 2, 'Partnered', 'NSW', 4338.66];
        yield 'Partnered, 3 dependants, NSW' => [2, 3, 'Partnered', 'NSW', 4615.78];
        yield 'Partnered, 4 dependants, NSW' => [2, 4, 'Partnered', 'NSW', 4897.23];
        yield 'Partnered, 5 dependants, NSW' => [2, 5, 'Partnered', 'NSW', 5174.35];
        yield 'Partnered, 6 dependants, NSW' => [2, 6, 'Partnered', 'NSW', 5455.80];
        yield 'Partnered, 7 dependants, NSW' => [2, 7, 'Partnered', 'NSW', 5732.92];
        yield 'Partnered, 8 dependants, NSW' => [2, 8, 'Partnered', 'NSW', 6010.04];

        // NT
        // Single
        yield 'Single, 0 dependants, NT' => [1, 0, 'Single', 'NT', 2866.46];
        yield 'Single, 1 dependant, NT' => [1, 1, 'Single', 'NT', 3251.83];
        yield 'Single, 2 dependants, NT' => [1, 2, 'Single', 'NT', 3628.54];
        yield 'Single, 3 dependants, NT' => [1, 3, 'Single', 'NT', 4078.86];
        yield 'Single, 4 dependants, NT' => [1, 4, 'Single', 'NT', 4524.85];
        yield 'Single, 5 dependants, NT' => [1, 5, 'Single', 'NT', 4975.17];
        yield 'Single, 6 dependants, NT' => [1, 6, 'Single', 'NT', 5425.49];
        yield 'Single, 7 dependants, NT' => [1, 7, 'Single', 'NT', 5871.48];
        yield 'Single, 8 dependants, NT' => [1, 8, 'Single', 'NT', 6321.80];

        // Partnered
        yield 'Partnered, 0 dependants, NT' => [2, 0, 'Partnered', 'NT', 3853.70];
        yield 'Partnered, 1 dependant, NT' => [2, 1, 'Partnered', 'NT', 4139.48];
        yield 'Partnered, 2 dependants, NT' => [2, 2, 'Partnered', 'NT', 4381.96];
        yield 'Partnered, 3 dependants, NT' => [2, 3, 'Partnered', 'NT', 4659.08];
        yield 'Partnered, 4 dependants, NT' => [2, 4, 'Partnered', 'NT', 4936.20];
        yield 'Partnered, 5 dependants, NT' => [2, 5, 'Partnered', 'NT', 5217.65];
        yield 'Partnered, 6 dependants, NT' => [2, 6, 'Partnered', 'NT', 5494.77];
        yield 'Partnered, 7 dependants, NT' => [2, 7, 'Partnered', 'NT', 5776.22];
        yield 'Partnered, 8 dependants, NT' => [2, 8, 'Partnered', 'NT', 6053.34];

        // QLD
        // Single
        yield 'Single, 0 dependants, QLD' => [1, 0, 'Single', 'QLD', 2849.14];
        yield 'Single, 1 dependant, QLD' => [1, 1, 'Single', 'QLD', 3234.51];
        yield 'Single, 2 dependants, QLD' => [1, 2, 'Single', 'QLD', 3611.22];
        yield 'Single, 3 dependants, QLD' => [1, 3, 'Single', 'QLD', 4057.21];
        yield 'Single, 4 dependants, QLD' => [1, 4, 'Single', 'QLD', 4507.53];
        yield 'Single, 5 dependants, QLD' => [1, 5, 'Single', 'QLD', 4957.85];
        yield 'Single, 6 dependants, QLD' => [1, 6, 'Single', 'QLD', 5403.84];
        yield 'Single, 7 dependants, QLD' => [1, 7, 'Single', 'QLD', 5854.16];
        yield 'Single, 8 dependants, QLD' => [1, 8, 'Single', 'QLD', 6300.15];

        // Partnered
        yield 'Partnered, 0 dependants, QLD' => [2, 0, 'Partnered', 'QLD', 3836.38];
        yield 'Partnered, 1 dependant, QLD' => [2, 1, 'Partnered', 'QLD', 4122.16];
        yield 'Partnered, 2 dependants, QLD' => [2, 2, 'Partnered', 'QLD', 4360.31];
        yield 'Partnered, 3 dependants, QLD' => [2, 3, 'Partnered', 'QLD', 4641.76];
        yield 'Partnered, 4 dependants, QLD' => [2, 4, 'Partnered', 'QLD', 4918.88];
        yield 'Partnered, 5 dependants, QLD' => [2, 5, 'Partnered', 'QLD', 5196.00];
        yield 'Partnered, 6 dependants, QLD' => [2, 6, 'Partnered', 'QLD', 5477.45];
        yield 'Partnered, 7 dependants, QLD' => [2, 7, 'Partnered', 'QLD', 5754.57];
        yield 'Partnered, 8 dependants, QLD' => [2, 8, 'Partnered', 'QLD', 6036.02];

        // SA
        // Single
        yield 'Single, 0 dependants, SA' => [1, 0, 'Single', 'SA', 2797.18];
        yield 'Single, 1 dependant, SA' => [1, 1, 'Single', 'SA', 3182.55];
        yield 'Single, 2 dependants, SA' => [1, 2, 'Single', 'SA', 3559.26];
        yield 'Single, 3 dependants, SA' => [1, 3, 'Single', 'SA', 4005.25];
        yield 'Single, 4 dependants, SA' => [1, 4, 'Single', 'SA', 4451.24];
        yield 'Single, 5 dependants, SA' => [1, 5, 'Single', 'SA', 4901.56];
        yield 'Single, 6 dependants, SA' => [1, 6, 'Single', 'SA', 5347.55];
        yield 'Single, 7 dependants, SA' => [1, 7, 'Single', 'SA', 5797.87];
        yield 'Single, 8 dependants, SA' => [1, 8, 'Single', 'SA', 6243.86];

        // Partnered
        yield 'Partnered, 0 dependants, SA' => [2, 0, 'Partnered', 'SA', 3780.09];
        yield 'Partnered, 1 dependant, SA' => [2, 1, 'Partnered', 'SA', 4070.20];
        yield 'Partnered, 2 dependants, SA' => [2, 2, 'Partnered', 'SA', 4308.35];
        yield 'Partnered, 3 dependants, SA' => [2, 3, 'Partnered', 'SA', 4585.47];
        yield 'Partnered, 4 dependants, SA' => [2, 4, 'Partnered', 'SA', 4866.92];
        yield 'Partnered, 5 dependants, SA' => [2, 5, 'Partnered', 'SA', 5144.04];
        yield 'Partnered, 6 dependants, SA' => [2, 6, 'Partnered', 'SA', 5421.16];
        yield 'Partnered, 7 dependants, SA' => [2, 7, 'Partnered', 'SA', 5702.61];
        yield 'Partnered, 8 dependants, SA' => [2, 8, 'Partnered', 'SA', 5979.73];

        // TAS
        // Single
        yield 'Single, 0 dependants, TAS' => [1, 0, 'Single', 'TAS', 2875.12];
        yield 'Single, 1 dependant, TAS' => [1, 1, 'Single', 'TAS', 3260.49];
        yield 'Single, 2 dependants, TAS' => [1, 2, 'Single', 'TAS', 3637.20];
        yield 'Single, 3 dependants, TAS' => [1, 3, 'Single', 'TAS', 4087.52];
        yield 'Single, 4 dependants, TAS' => [1, 4, 'Single', 'TAS', 4533.51];
        yield 'Single, 5 dependants, TAS' => [1, 5, 'Single', 'TAS', 4983.83];
        yield 'Single, 6 dependants, TAS' => [1, 6, 'Single', 'TAS', 5434.15];
        yield 'Single, 7 dependants, TAS' => [1, 7, 'Single', 'TAS', 5884.47];
        yield 'Single, 8 dependants, TAS' => [1, 8, 'Single', 'TAS', 6330.46];

        // Partnered
        yield 'Partnered, 0 dependants, TAS' => [2, 0, 'Partnered', 'TAS', 3862.36];
        yield 'Partnered, 1 dependant, TAS' => [2, 1, 'Partnered', 'TAS', 4148.14];
        yield 'Partnered, 2 dependants, TAS' => [2, 2, 'Partnered', 'TAS', 4386.29];
        yield 'Partnered, 3 dependants, TAS' => [2, 3, 'Partnered', 'TAS', 4667.74];
        yield 'Partnered, 4 dependants, TAS' => [2, 4, 'Partnered', 'TAS', 4944.86];
        yield 'Partnered, 5 dependants, TAS' => [2, 5, 'Partnered', 'TAS', 5226.31];
        yield 'Partnered, 6 dependants, TAS' => [2, 6, 'Partnered', 'TAS', 5503.43];
        yield 'Partnered, 7 dependants, TAS' => [2, 7, 'Partnered', 'TAS', 5780.55];
        yield 'Partnered, 8 dependants, TAS' => [2, 8, 'Partnered', 'TAS', 6062.00];

        // VIC
        // Single
        yield 'Single, 0 dependants, VIC' => [1, 0, 'Single', 'VIC', 2940.07];
        yield 'Single, 1 dependant, VIC' => [1, 1, 'Single', 'VIC', 3325.44];
        yield 'Single, 2 dependants, VIC' => [1, 2, 'Single', 'VIC', 3702.15];
        yield 'Single, 3 dependants, VIC' => [1, 3, 'Single', 'VIC', 4148.14];
        yield 'Single, 4 dependants, VIC' => [1, 4, 'Single', 'VIC', 4598.46];
        yield 'Single, 5 dependants, VIC' => [1, 5, 'Single', 'VIC', 5048.78];
        yield 'Single, 6 dependants, VIC' => [1, 6, 'Single', 'VIC', 5499.10];
        yield 'Single, 7 dependants, VIC' => [1, 7, 'Single', 'VIC', 5949.42];
        yield 'Single, 8 dependants, VIC' => [1, 8, 'Single', 'VIC', 6399.74];

        // Partnered
        yield 'Partnered, 0 dependants, VIC' => [2, 0, 'Partnered', 'VIC', 3927.31];
        yield 'Partnered, 1 dependant, VIC' => [2, 1, 'Partnered', 'VIC', 4213.09];
        yield 'Partnered, 2 dependants, VIC' => [2, 2, 'Partnered', 'VIC', 4451.24];
        yield 'Partnered, 3 dependants, VIC' => [2, 3, 'Partnered', 'VIC', 4728.36];
        yield 'Partnered, 4 dependants, VIC' => [2, 4, 'Partnered', 'VIC', 5009.81];
        yield 'Partnered, 5 dependants, VIC' => [2, 5, 'Partnered', 'VIC', 5286.93];
        yield 'Partnered, 6 dependants, VIC' => [2, 6, 'Partnered', 'VIC', 5568.38];
        yield 'Partnered, 7 dependants, VIC' => [2, 7, 'Partnered', 'VIC', 5845.50];
        yield 'Partnered, 8 dependants, VIC' => [2, 8, 'Partnered', 'VIC', 6126.95];

        // WA
        // Single
        yield 'Single, 0 dependants, WA' => [1, 0, 'Single', 'WA', 2797.18];
        yield 'Single, 1 dependant, WA' => [1, 1, 'Single', 'WA', 3182.55];
        yield 'Single, 2 dependants, WA' => [1, 2, 'Single', 'WA', 3559.26];
        yield 'Single, 3 dependants, WA' => [1, 3, 'Single', 'WA', 4005.25];
        yield 'Single, 4 dependants, WA' => [1, 4, 'Single', 'WA', 4451.24];
        yield 'Single, 5 dependants, WA' => [1, 5, 'Single', 'WA', 4901.56];
        yield 'Single, 6 dependants, WA' => [1, 6, 'Single', 'WA', 5347.55];
        yield 'Single, 7 dependants, WA' => [1, 7, 'Single', 'WA', 5797.87];
        yield 'Single, 8 dependants, WA' => [1, 8, 'Single', 'WA', 6243.86];

        // Partnered
        yield 'Partnered, 0 dependants, WA' => [2, 0, 'Partnered', 'WA', 3780.09];
        yield 'Partnered, 1 dependant, WA' => [2, 1, 'Partnered', 'WA', 4070.20];
        yield 'Partnered, 2 dependants, WA' => [2, 2, 'Partnered', 'WA', 4308.35];
        yield 'Partnered, 3 dependants, WA' => [2, 3, 'Partnered', 'WA', 4585.47];
        yield 'Partnered, 4 dependants, WA' => [2, 4, 'Partnered', 'WA', 4866.92];
        yield 'Partnered, 5 dependants, WA' => [2, 5, 'Partnered', 'WA', 5144.04];
        yield 'Partnered, 6 dependants, WA' => [2, 6, 'Partnered', 'WA', 5421.16];
        yield 'Partnered, 7 dependants, WA' => [2, 7, 'Partnered', 'WA', 5702.61];
        yield 'Partnered, 8 dependants, WA' => [2, 8, 'Partnered', 'WA', 5979.73];
    }
}
