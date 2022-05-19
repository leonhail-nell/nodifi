<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self friday()
 * @method static self monday()
 * @method static self saturday()
 * @method static self sunday()
 * @method static self thursday()
 * @method static self tuesday()
 * @method static self wednesday()
 *
 * @method static bool isFriday(int|string $value = null)
 * @method static bool isMonday(int|string $value = null)
 * @method static bool isSaturday(int|string $value = null)
 * @method static bool isSunday(int|string $value = null)
 * @method static bool isThursday(int|string $value = null)
 * @method static bool isTuesday(int|string $value = null)
 * @method static bool isWednesday(int|string $value = null)
 */
class DayOfWeek extends Enum
{
    protected static function values(): array
    {
        return [
            'friday' => 'Friday',
            'monday' => 'Monday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
            'thursday' => 'Thursday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
        ];
    }
}
