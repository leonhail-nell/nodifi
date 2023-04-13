<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Latitude;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookupTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class LatitudeLookupTest extends HemsLookupTest
{
    protected function calculator(): string
    {
        return Latitude::class;
    }

    public function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2884.96];
        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3289.52];
        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA', 3698.24];
        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA', 4176.64];
        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA', 4607.20];
        yield 'Single, 5 dependants' => [1, 5, 'Single', 'SA', 5037.76];
        yield 'Single, 6 dependants' => [1, 6, 'Single', 'SA', 5468.32];
        yield 'Single, 7 dependants' => [1, 7, 'Single', 'SA', 5898.88];
        yield 'Single, 8 dependants' => [1, 8, 'Single', 'SA', 6329.44];
        yield 'Single, 9 dependants' => [1, 9, 'Single', 'SA', 6329.44];

        // Partnered
        yield 'Partnered, 0 dependants' => [1, 0, 'Partnered', 'SA', 3916.64];
        yield 'Partnered, 1 dependants' => [1, 1, 'Partnered', 'SA', 4261.92];
        yield 'Partnered, 2 dependants' => [1, 2, 'Partnered', 'SA', 4536.48];
        yield 'Partnered, 3 dependants' => [1, 3, 'Partnered', 'SA', 4806.88];
        yield 'Partnered, 4 dependants' => [1, 4, 'Partnered', 'SA', 5104.32];
        yield 'Partnered, 5 dependants' => [1, 5, 'Partnered', 'SA', 5401.76];
        yield 'Partnered, 6 dependants' => [1, 6, 'Partnered', 'SA', 5699.20];
        yield 'Partnered, 7 dependants' => [1, 7, 'Partnered', 'SA', 5996.64];
        yield 'Partnered, 8 dependants' => [1, 8, 'Partnered', 'SA', 6294.08];
        yield 'Partnered, 9 dependants' => [1, 9, 'Partnered', 'SA', 6294.08];
    }
}
