<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Lookup;

use App\Nodifi\Serviceability\Calculator\Latitude;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\HemsLookup;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('HemsLookup')]
class LatitudeLookupTest extends HemsLookup
{
    public static function hemsLookupProvider(): iterable
    {
        // Single
        yield 'Single, 0 dependants' => [1, 0, 'Single', 'SA', 2939.04];

        yield 'Single, 1 dependants' => [1, 1, 'Single', 'SA', 3414.32];

        yield 'Single, 2 dependants' => [1, 2, 'Single', 'SA', 3893.76];

        yield 'Single, 3 dependants' => [1, 3, 'Single', 'SA', 4372.16];

        yield 'Single, 4 dependants' => [1, 4, 'Single', 'SA', 4850.56];

        yield 'Single, 5 dependants' => [1, 5, 'Single', 'SA', 5328.96];

        yield 'Single, 6 dependants' => [1, 6, 'Single', 'SA', 5807.36];

        yield 'Single, 7 dependants' => [1, 7, 'Single', 'SA', 6285.76];

        yield 'Single, 8 dependants' => [1, 8, 'Single', 'SA', 6764.16];

        yield 'Single, 9 dependants' => [1, 9, 'Single', 'SA', 6764.16];

        // Partnered
        yield 'Partnered, 0 dependants' => [2, 0, 'Partnered', 'SA', 4082.00];

        yield 'Partnered, 1 dependants' => [2, 1, 'Partnered', 'SA', 4460.56];

        yield 'Partnered, 2 dependants' => [2, 2, 'Partnered', 'SA', 4772.56];

        yield 'Partnered, 3 dependants' => [2, 3, 'Partnered', 'SA', 5033.60];

        yield 'Partnered, 4 dependants' => [2, 4, 'Partnered', 'SA', 5350.80];

        yield 'Partnered, 5 dependants' => [2, 5, 'Partnered', 'SA', 5668.00];

        yield 'Partnered, 6 dependants' => [2, 6, 'Partnered', 'SA', 5985.20];

        yield 'Partnered, 7 dependants' => [2, 7, 'Partnered', 'SA', 6302.40];

        yield 'Partnered, 8 dependants' => [2, 8, 'Partnered', 'SA', 6619.60];

        yield 'Partnered, 9 dependants' => [2, 9, 'Partnered', 'SA', 6619.60];
    }

    protected function calculator(): string
    {
        return Latitude::class;
    }
}
