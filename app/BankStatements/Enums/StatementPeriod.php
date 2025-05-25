<?php

declare(strict_types=1);

namespace App\BankStatements\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum StatementPeriod: int
{
    case NinetyDays = 90;

    case OneHundredAndEightyDays = 180;

    case ThreeHundredAndSixtyFiveDays = 365;
}
