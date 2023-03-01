<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self weekly()
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self annually()
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isAnnually(int|string $value = null)
 */
class Frequency extends Enum
{
    protected static function values(): array
    {
        return [
            'weekly' => 'Weekly',
            'fortnightly' => 'Fortnightly',
            'monthly' => 'Monthly',
            'annually' => 'Annually',
        ];
    }
}
