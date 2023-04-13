<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self high()
 * @method static self low()
 * @method static self medium()
 * @method static self isHigh(int|string $value = null)
 * @method static self isLow(int|string $value = null)
 * @method static self isMedium(int|string $value = null)
 */
class RiskRating extends Enum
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
