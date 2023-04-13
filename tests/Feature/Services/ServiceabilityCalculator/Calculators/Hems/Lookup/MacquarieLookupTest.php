<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Macquarie;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookupTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group HemsLookup
 */
class MacquarieLookupTest extends HemsLookupTest
{
    protected function calculator(): string
    {
        return Macquarie::class;
    }

    public function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2820];
        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3205];
        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA', 3636];
        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA', 4136];
        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA', 4575];
        yield 'Single, 5 dependants' => [1, 5, 'Single', 'SA', 5014];
        yield 'Single, 6 dependants' => [1, 6, 'Single', 'SA', 5453];
        yield 'Single, 7 dependants' => [1, 7, 'Single', 'SA', 5892];
        yield 'Single, 8 dependants' => [1, 8, 'Single', 'SA', 6331];
        yield 'Single, 9 dependants' => [1, 9, 'Single', 'SA', 6331];

        // Partnered
        yield 'Partnered, 0 dependants' => [1, 0, 'Partnered', 'SA', 3835];
        yield 'Partnered, 1 dependants' => [1, 1, 'Partnered', 'SA', 4168];
        yield 'Partnered, 2 dependants' => [1, 2, 'Partnered', 'SA', 4451];
        yield 'Partnered, 3 dependants' => [1, 3, 'Partnered', 'SA', 4721];
        yield 'Partnered, 4 dependants' => [1, 4, 'Partnered', 'SA', 5017];
        yield 'Partnered, 5 dependants' => [1, 5, 'Partnered', 'SA', 5313];
        yield 'Partnered, 6 dependants' => [1, 6, 'Partnered', 'SA', 5609];
        yield 'Partnered, 7 dependants' => [1, 7, 'Partnered', 'SA', 5905];
        yield 'Partnered, 8 dependants' => [1, 8, 'Partnered', 'SA', 6201];
        yield 'Partnered, 9 dependants' => [1, 9, 'Partnered', 'SA', 6201];
    }
}
