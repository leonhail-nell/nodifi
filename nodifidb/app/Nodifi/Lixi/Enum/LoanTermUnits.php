<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self days()
 * @method static self months()
 * @method static self weeks()
 * @method static self years()
 *
 * @method static bool isDays(int|string $value = null)
 * @method static bool isMonths(int|string $value = null)
 * @method static bool isWeeks(int|string $value = null)
 * @method static bool isYears(int|string $value = null)
 */
class LoanTermUnits extends Enum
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
