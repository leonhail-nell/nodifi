<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Enums\Commission\Type as NodifiCommissionType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Type: int
{
    case Revenue = 1;

    case Expense = 2;

    public function toNodifi(): ?NodifiCommissionType
    {
        return match (true) {
            self::Revenue => NodifiCommissionType::Revenue,
            self::Expense => NodifiCommissionType::Expense,
            default => null,
        };
    }
}
