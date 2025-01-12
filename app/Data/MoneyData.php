<?php

declare(strict_types=1);

namespace App\Data;

use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MoneyData extends Data
{
    public function __construct(
        public string $value,
        public string $currency,
    ) {}

    public static function fromValue(Money|int|float|null $value): MoneyData
    {
        return new self(
            Money::make($value)->toDecimal(),
            Money::make($value)->toDollars(),
        );
    }
}
