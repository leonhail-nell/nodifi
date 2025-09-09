<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Pepper;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookup;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class PepperLookupTest extends HemsLookup
{
    public static function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2988.18];

        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3446.91];

        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA', 3907.76];

        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA', 4368.65];

        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA', 4368.65];

        // Partnered
        yield 'Partnered, 0 dependants' => [2, 0, 'Partnered', 'SA', 4088.20];

        yield 'Partnered, 1 dependants' => [2, 1, 'Partnered', 'SA', 4451.68];

        yield 'Partnered, 2 dependants' => [2, 2, 'Partnered', 'SA', 4752.02];

        yield 'Partnered, 3 dependants' => [2, 3, 'Partnered', 'SA', 5002.83];

        yield 'Partnered, 4 dependants' => [2, 4, 'Partnered', 'SA', 5002.83];
    }

    protected function calculator(): string
    {
        return Pepper::class;
    }
}
