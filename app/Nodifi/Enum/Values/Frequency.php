<?php

namespace App\Nodifi\Enum\Values;

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Concerns\Enum\MakeWhenFilled;
use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Contracts\MonthlyFrequency;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Carbon\CarbonInterval;
use Illuminate\Support\Str;
use RuntimeException;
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
 * @method static self structured()
 * @method static bool isDaily(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isHalfYearly(int|string $value = null)
 * @method static bool isAnnual(int|string $value = null)
 * @method static bool isStructured(int|string $value = null)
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
            'Structured' => 12,
        ][$this->value] ?? 1;
    }

    public function monthlyDividend(): float
    {
        return [
            'Fortnightly' => 2.165,
            'Weekly' => 4.333,
        ][$this->value] ?? 1;
    }

    public function unit(?int $periods = null): string
    {
        $unit = match (true) {
            $this->isDaily() => 'days',
            $this->isWeekly() => 'weeks',
            $this->isFortnightly() => 'weeks',
            $this->isMonthly() => 'months',
            $this->isQuarterly() => 'quarters',
            $this->isHalfYearly() => 'months',
            $this->isAnnual() => 'years',
            $this->isStructured() => 'months',
        };

        return match (true) {
            $this->isFortnightly() && is_null($periods) => '2 weeks',
            $this->isFortnightly() => sprintf('%d weeks', $periods * 2),
            $this->isHalfYearly() && is_null($periods) => '6 months',
            $this->isHalfYearly() => sprintf('%d months', $periods * 6),
            is_null($periods) => "1 {$unit}",
            default => "{$periods} {$unit}",
        };
    }

    public function suffixSingular(): string
    {
        return match (true) {
            $this->isDaily() => 'Day',
            $this->isWeekly() => 'Week',
            $this->isFortnightly() => 'Fortnight',
            $this->isMonthly() => 'Month',
            $this->isQuarterly() => 'Quarter',
            $this->isHalfYearly() => 'Half-year',
            $this->isAnnual() => 'Year',
            $this->isStructured() => 'Month',
            default => '',
        };
    }

    public function suffix(): string
    {
        return Str::of($this->suffixSingular())->plural();
    }

    public function interval(): CarbonInterval
    {
        return match (true) {
            $this->isDaily() => CarbonInterval::day(),
            $this->isWeekly() => CarbonInterval::week(),
            $this->isFortnightly() => CarbonInterval::weeks(2),
            $this->isMonthly() => CarbonInterval::month(),
            $this->isQuarterly() => CarbonInterval::months(3),
            $this->isHalfYearly() => CarbonInterval::months(6),
            $this->isAnnual() => CarbonInterval::year(),
            $this->isStructured() => CarbonInterval::month(),
        };
    }

    public function toStructuredPaymentsCalculatorFrequency(): PaymentFrequency
    {
        return match (true) {
            $this->isWeekly() => PaymentFrequency::Weekly,
            $this->isFortnightly() => PaymentFrequency::Fortnightly,
            $this->isMonthly() => PaymentFrequency::Monthly,
            $this->isQuarterly() => PaymentFrequency::Quarterly,
            $this->isHalfYearly() => PaymentFrequency::HalfYearly,
            $this->isAnnual() => PaymentFrequency::Annual,
            $this->isStructured() => PaymentFrequency::Structured,
            default => throw new RuntimeException("Structured payment calculator does not support frequency `{$this->value}`."),
        };
    }
}
