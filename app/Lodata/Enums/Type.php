<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Enums\FinancialLog;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Type: int
{
    case Revenue = 1;

    case Expense = 2;

    public function toNodifi(): FinancialLog\Type
    {
        return match ($this) {
            self::Revenue => FinancialLog\Type::Revenue,
            self::Expense => FinancialLog\Type::Expense,
        };
    }
}
