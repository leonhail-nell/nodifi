<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Contracts\MonthlyFrequency;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self daily()
 * @method static self weekly()
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self quarterly()
 * @method static self halfYearly()
 * @method static self annual()
 * @method static bool isDaily(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isHalfYearly(int|string $value = null)
 * @method static bool isAnnual(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Frequency extends Value implements AnnualisedFrequency, MonthlyFrequency
{
    use MakeWhenFilled;
    use TriesFromNull;

    public function annualMultiplier(): int
    {
        return [
            'Daily' => 365,
            'Weekly' => 52,
            'Fortnightly' => 26,
            'Monthly' => 12,
            'Quarterly' => 4,
            'Half-Yearly' => 2,
        ][$this->value] ?? 1;
    }

    public function monthlyDividend(): float
    {
        return [
            'Fortnightly' => 2.165,
            'Weekly' => 4.333,
        ][$this->value] ?? 1;
    }
}
