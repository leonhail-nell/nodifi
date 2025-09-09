<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Macquarie;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookup;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class MacquarieLookupTest extends HemsLookup
{
    public static function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2826];

        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3283];

        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA',  3744];

        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA',  4204];

        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA',  4664];

        yield 'Single, 5 dependants' => [1, 5, 'Single', 'SA',  5124];

        yield 'Single, 6 dependants' => [1, 6, 'Single', 'SA',  5584];

        yield 'Single, 7 dependants' => [1, 7, 'Single', 'SA',  6044];

        yield 'Single, 8 dependants' => [1, 8, 'Single', 'SA', 6504];

        yield 'Single, 9 dependants' => [1, 9, 'Single', 'SA', 6504];

        // Partnered
        yield 'Partnered, 0 dependants' => [2, 0, 'Partnered', 'SA', 3925];

        yield 'Partnered, 1 dependants' => [2, 1, 'Partnered', 'SA', 4289];

        yield 'Partnered, 2 dependants' => [2, 2, 'Partnered', 'SA', 4589];

        yield 'Partnered, 3 dependants' => [2, 3, 'Partnered', 'SA', 4840];

        yield 'Partnered, 4 dependants' => [2, 4, 'Partnered', 'SA', 5145];

        yield 'Partnered, 5 dependants' => [2, 5, 'Partnered', 'SA', 5450];

        yield 'Partnered, 6 dependants' => [2, 6, 'Partnered', 'SA', 5755];

        yield 'Partnered, 7 dependants' => [2, 7, 'Partnered', 'SA', 6060];

        yield 'Partnered, 8 dependants' => [2, 8, 'Partnered', 'SA', 6365];

        yield 'Partnered, 9 dependants' => [2, 9, 'Partnered', 'SA', 6365];
    }

    protected function calculator(): string
    {
        return Macquarie::class;
    }
}
