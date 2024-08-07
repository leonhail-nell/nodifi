<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self weekly()
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 */
class InstalmentsFrequency extends Enum
{
    protected static function values(): array
    {
        return [
            'fortnightly' => 'Fortnightly',
            'monthly' => 'Monthly',
            'weekly' => 'Weekly',
        ];
    }
}
