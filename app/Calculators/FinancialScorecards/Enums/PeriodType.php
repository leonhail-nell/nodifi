<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PeriodType: string
{
    case Financial = 'Financial Year';

    case Calendar = 'Calendar Year';
}
