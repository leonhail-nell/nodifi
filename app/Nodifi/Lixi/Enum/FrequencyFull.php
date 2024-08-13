<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Lixi\Enum;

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
class FrequencyFull extends Enum implements AnnualisedFrequency
{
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

    public function annualMultiplier(): int
    {
        return [
            'daily' => 365,
            'fortnightly' => 26,
            'halfYearly' => 2,
            'monthly' => 12,
            'oneOff' => 1,
            'quarterly' => 4,
            'seasonal' => 1,
            'weekly' => 52,
            'yearly' => 1,
        ][$this->label] ?? 1;
    }

    public function toNodifi(): ?string
    {
        return [
            'yearly' => 'Annual',
        ][$this->label] ?? $this->value;
    }
}
