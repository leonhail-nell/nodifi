<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self acres()
 * @method static self hectares()
 * @method static self squareMetres()
 *
 * @method static bool isAcres(int|string $value = null)
 * @method static bool isHectares(int|string $value = null)
 * @method static bool isSquareMetres(int|string $value = null)
 */
class LandAreaUnits extends Enum
{
    protected static function values(): array
    {
        return [
            'acres' => 'Acres',
            'hectares' => 'Hectares',
            'squareMetres' => 'Square Metres',
        ];
    }
}
