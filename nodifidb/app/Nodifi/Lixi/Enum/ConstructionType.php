<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fullConstruction()
 * @method static self homeExtension()
 * @method static self houseLandPackage()
 * @method static self minorNonStructuralRepairs()
 * @method static self renovation()
 *
 * @method static bool isFullConstruction(int|string $value = null)
 * @method static bool isHomeExtension(int|string $value = null)
 * @method static bool isHouseLandPackage(int|string $value = null)
 * @method static bool isMinorNonStructuralRepairs(int|string $value = null)
 * @method static bool isRenovation(int|string $value = null)
 */
class ConstructionType extends Enum
{
    protected static function values(): array
    {
        return [
            'fullConstruction' => 'Full Construction',
            'homeExtension' => 'Home Extension',
            'houseLandPackage' => 'House Land Package',
            'minorNonStructuralRepairs' => 'Minor Non Structural Repairs',
            'renovation' => 'Renovation',
        ];
    }
}
