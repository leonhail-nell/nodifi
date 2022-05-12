<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self days()
 * @method static self hours()
 * @method static self km()
 * @method static self months()
 * @method static self years()
 *
 * @method static self isDays(int|string $value = null)
 * @method static self isHours(int|string $value = null)
 * @method static self isKm(int|string $value = null)
 * @method static self isMonths(int|string $value = null)
 * @method static self isYears(int|string $value = null)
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
