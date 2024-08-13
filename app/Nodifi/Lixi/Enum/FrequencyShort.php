<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Lixi\Enum;

/**
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self weekly()
 * @method static self yearly()
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isYearly(int|string $value = null)
 */
class FrequencyShort extends Enum implements AnnualisedFrequency
{
    protected static function values(): array
    {
        return [
            'fortnightly' => 'Fortnightly',
            'monthly' => 'Monthly',
            'weekly' => 'Weekly',
            'yearly' => 'Yearly',
        ];
    }

    public function annualMultiplier(): int
    {
        return [
            'fortnightly' => 26,
            'monthly' => 12,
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
