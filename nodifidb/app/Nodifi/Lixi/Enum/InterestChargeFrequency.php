<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isDaily(int|string $value = null)
 * @method static self isEveryTwoMonths(int|string $value = null)
 * @method static self isFortnightly(int|string $value = null)
 * @method static self isHalfYearly(int|string $value = null)
 * @method static self isMonthly(int|string $value = null)
 * @method static self isQuarterly(int|string $value = null)
 * @method static self isWeekly(int|string $value = null)
 * @method static self isYearly(int|string $value = null)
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
