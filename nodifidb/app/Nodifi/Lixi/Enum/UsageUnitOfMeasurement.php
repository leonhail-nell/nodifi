<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self days()
 * @method static self hours()
 * @method static self km()
 * @method static self months()
 * @method static self years()
 *
 * @method static bool isDays(int|string $value = null)
 * @method static bool isHours(int|string $value = null)
 * @method static bool isKm(int|string $value = null)
 * @method static bool isMonths(int|string $value = null)
 * @method static bool isYears(int|string $value = null)
 */
class UsageUnitOfMeasurement extends Enum
{
    protected static function values(): array
    {
        return [
            'days' => 'Days',
            'hours' => 'Hours',
            'km' => 'Km',
            'months' => 'Months',
            'years' => 'Years',
        ];
    }
}
