<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self daily()
 * @method static self everyTwoMonths()
 * @method static self fortnightly()
 * @method static self halfYearly()
 * @method static self monthly()
 * @method static self quarterly()
 * @method static self weekly()
 * @method static self yearly()
 *
 * @method static bool isDaily(int|string $value = null)
 * @method static bool isEveryTwoMonths(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isHalfYearly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isYearly(int|string $value = null)
 */
class InterestChargeFrequency extends Enum
{
    protected static function values(): array
    {
        return [
            'daily' => 'Daily',
            'everyTwoMonths' => 'Every Two Months',
            'fortnightly' => 'Fortnightly',
            'halfYearly' => 'Half Yearly',
            'monthly' => 'Monthly',
            'quarterly' => 'Quarterly',
            'weekly' => 'Weekly',
            'yearly' => 'Yearly',
        ];
    }
}
