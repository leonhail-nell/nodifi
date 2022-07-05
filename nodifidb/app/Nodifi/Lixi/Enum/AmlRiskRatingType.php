<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self high()
 * @method static self low()
 * @method static self medium()
 *
 * @method static bool isHigh(int|string $value = null)
 * @method static bool isLow(int|string $value = null)
 * @method static bool isMedium(int|string $value = null)
 */
class AmlRiskRatingType extends Enum
{
    protected static function values(): array
    {
        return [
            'high' => 'High',
            'low' => 'Low',
            'medium' => 'Medium',
        ];
    }
}
