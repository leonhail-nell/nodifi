<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self asap()
 * @method static self anytime()
 * @method static self morning()
 * @method static self afternoon()
 * @method static bool isAsap(int|string $value = null)
 * @method static bool isAnytime(int|string $value = null)
 * @method static bool isMorning(int|string $value = null)
 * @method static bool isAfternoon(int|string $value = null)
 */
class BestTimeToCall extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'asap' => 'ASAP',
            'anytime' => 'Anytime',
            'morning' => 'Morning',
            'afternoon' => 'Afternoon',
        ];
    }
}
