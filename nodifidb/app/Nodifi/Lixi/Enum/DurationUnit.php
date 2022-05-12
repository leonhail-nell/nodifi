<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self days()
 * @method static self months()
 * @method static self weeks()
 * @method static self year()
 * @method static self isDays(int|string $value = null)
 * @method static self isMonths(int|string $value = null)
 * @method static self isWeeks(int|string $value = null)
 * @method static self isYear(int|string $value = null)
 */
class DurationUnit extends Enum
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
