<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self lightIndustrial()
 * @method static self nonSpecialisedIndustrial()
 * @method static self other()
 *
 * @method static bool isLightIndustrial(int|string $value = null)
 * @method static bool isNonSpecialisedIndustrial(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class IndustrialType extends Enum
{
    protected static function values(): array
    {
        return [
            'lightIndustrial' => 'Light Industrial',
            'nonSpecialisedIndustrial' => 'Non Specialised Industrial',
            'other' => 'Other',
        ];
    }
}
