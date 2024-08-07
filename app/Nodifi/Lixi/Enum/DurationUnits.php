<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self days()
 * @method static self months()
 * @method static self weeks()
 * @method static self years()
 * @method static bool isDays(int|string $value = null)
 * @method static bool isMonths(int|string $value = null)
 * @method static bool isWeeks(int|string $value = null)
 * @method static bool isYears(int|string $value = null)
 */
class DurationUnits extends Enum
{
    protected static function values(): array
    {
        return [
            'days' => 'Days',
            'months' => 'Months',
            'weeks' => 'Weeks',
            'years' => 'Years',
        ];
    }
}
