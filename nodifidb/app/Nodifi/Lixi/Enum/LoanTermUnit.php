<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self isDays(int|string $value = null)
 * @method static self months()
 * @method static self weeks()
 * @method static self years()
 *
 * @method static self isDays(int|string $value = null)
 * @method static self isMonths(int|string $value = null)
 * @method static self isWeeks(int|string $value = null)
 * @method static self isYears(int|string $value = null)
 */
class LoanTermUnit extends Enum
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
