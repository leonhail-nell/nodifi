<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Frequency: string
{
    case Weekly = 'Weekly';

    case Fortnightly = 'Fortnightly';

    case Monthly = 'Monthly';

    case BiMonthly = 'Bi-Monthly';

    public function toDaysCycle(): int
    {
        return match ($this) {
            self::Weekly => 7,
            self::Fortnightly => 14,
            self::BiMonthly => 30,
            self::Monthly => 30,
        };
    }

    public function toAnnualCycle(): int
    {
        return match ($this) {
            self::Weekly => 52,
            self::Fortnightly => 26,
            self::BiMonthly => 24,
            self::Monthly => 12,
        };
    }
}
