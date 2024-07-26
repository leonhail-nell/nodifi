<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Enums\FinancialLog\Type as NodifiFinancialLogType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Type: int
{
    case Revenue = 1;

    case Expense = 2;

    public function toNodifi(): ?NodifiFinancialLogType
    {
        return match (true) {
            self::Revenue => NodifiFinancialLogType::Revenue,
            self::Expense => NodifiFinancialLogType::Expense,
            default => null,
        };
    }
}
