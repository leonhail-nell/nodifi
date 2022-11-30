<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Pepper;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookupTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class PepperLookupTest extends HemsLookupTest
{
    protected function calculator(): string
    {
        return Pepper::class;
    }

    public function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2971.36];
        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3369.68];
        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA', 3759.23];
        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA', 4135.10];
        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA', 4135.10];

        // Partnered
        yield 'Partnered, 0 dependants' => [1, 0, 'Partnered', 'SA', 3944.32];
        yield 'Partnered, 1 dependants' => [1, 1, 'Partnered', 'SA', 4237.43];
        yield 'Partnered, 2 dependants' => [1, 2, 'Partnered', 'SA', 4497.88];
        yield 'Partnered, 3 dependants' => [1, 3, 'Partnered', 'SA', 4737.07];
        yield 'Partnered, 4 dependants' => [1, 4, 'Partnered', 'SA', 4737.07];
    }
}
