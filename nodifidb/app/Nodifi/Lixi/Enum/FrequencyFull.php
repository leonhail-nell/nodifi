<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self daily()
 * @method static self fortnightly()
 * @method static self halfYearly()
 * @method static self monthly()
 * @method static self oneOff()
 * @method static self quarterly()
 * @method static self seasonal()
 * @method static self weekly()
 * @method static self yearly()
 *
 * @method static bool isDaily(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isHalfYearly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isOneOff(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isSeasonal(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isYearly(int|string $value = null)
 */
class FrequencyFull extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'yearly' => 'Annual',
        ], $this->label) ?: $this->value;
    }

    protected static function values(): array
    {
        return [
            'daily' => 'Daily',
            'fortnightly' => 'Fortnightly',
            'halfYearly' => 'Half Yearly',
            'monthly' => 'Monthly',
            'oneOff' => 'One Off',
            'quarterly' => 'Quarterly',
            'seasonal' => 'Seasonal',
            'weekly' => 'Weekly',
            'yearly' => 'Yearly',
        ];
    }
}
