<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self weekly()
 * @method static self yearly()
 *
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isYearly(int|string $value = null)
 */
class FrequencyShort extends Enum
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
            'fortnightly' => 'Fortnightly',
            'monthly' => 'Monthly',
            'weekly' => 'Weekly',
            'yearly' => 'Yearly',
        ];
    }
}
