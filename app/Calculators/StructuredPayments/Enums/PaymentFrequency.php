<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Enums;

use App\Nodifi\Enum\Values;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Carbon\CarbonInterval;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PaymentFrequency: string
{
    case Weekly = 'Weekly';

    case Fortnightly = 'Fortnightly';

    case Monthly = 'Monthly';

    case Quarterly = 'Quarterly';

    case HalfYearly = 'Half-Yearly';

    case Annual = 'Annual';

    case Structured = 'Structured';

    public function annualMultiplier(): int
    {
        return match ($this) {
            self::Weekly => 52,
            self::Fortnightly => 26,
            self::Monthly => 12,
            self::Quarterly => 4,
            self::HalfYearly => 2,
            self::Structured => 12,
            default => 1,
        };
    }

    public function unit(?int $periods = null): string
    {
        $unit = match ($this) {
            self::Weekly => 'weeks',
            self::Fortnightly => 'weeks',
            self::Monthly => 'months',
            self::Quarterly => 'quarters',
            self::HalfYearly => 'months',
            self::Annual => 'years',
            self::Structured => 'months',
        };

        return match (true) {
            $this === self::Fortnightly && is_null($periods) => '2 weeks',
            $this === self::Fortnightly => sprintf('%d weeks', $periods * 2),
            $this === self::HalfYearly && is_null($periods) => '6 months',
            $this === self::HalfYearly => sprintf('%d months', $periods * 6),
            is_null($periods) => "1 {$unit}",
            default => "{$periods} {$unit}",
        };
    }

    public function interval(): CarbonInterval
    {
        return match ($this) {
            self::Weekly => CarbonInterval::week(),
            self::Fortnightly => CarbonInterval::weeks(2),
            self::Monthly => CarbonInterval::month(),
            self::Quarterly => CarbonInterval::months(3),
            self::HalfYearly => CarbonInterval::months(6),
            self::Annual => CarbonInterval::year(),
            self::Structured => CarbonInterval::month(),
        };
    }

    public function toFrequencyValue(): Values\Frequency
    {
        return match ($this) {
            self::Weekly => Values\Frequency::weekly(),
            self::Fortnightly => Values\Frequency::fortnightly(),
            self::Monthly => Values\Frequency::monthly(),
            self::Quarterly => Values\Frequency::quarterly(),
            self::HalfYearly => Values\Frequency::halfYearly(),
            self::Annual => Values\Frequency::annual(),
            self::Structured => Values\Frequency::structured(),
        };
    }
}
