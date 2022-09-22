<?php

namespace App\Nodifi\Enum\Values;

use App\Nodifi\Contracts\AnnualisedFrequency;

/**
 * @method static self daily()
 * @method static self weekly()
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self quarterly()
 * @method static self halfYearly()
 * @method static self annual()
 *
 * @method static bool isDaily(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isHalfYearly(int|string $value = null)
 * @method static bool isAnnual(int|string $value = null)
 */
class Frequency extends Value implements AnnualisedFrequency
{
    public function annualMultiplier(): int
    {
        return [
            'Daily' => 365,
            'Weekly' => 52,
            'Fortnightly' => 26,
            'Monthly' => 12,
            'Quarterly' => 4,
            'Annual' => 1,
        ][$this->value];
    }
}
