<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IncomeExpenseAdjustment extends Data
{
    public function __construct(
        public string $id,
        public ?Money $amount,
        #[LiteralTypeScriptType('string')]
        public ?string $description = '',
    ) {
        $this->description ??= '';
    }

    public function toAnnual(string $numberOfMonths): self
    {
        return new self(
            id: $this->id,
            description: $this->description,
            amount: $this->amount
                ?->toRational()
                ->dividedBy($numberOfMonths)
                ->multipliedBy(12)
                ->toMoney()
        );
    }
}
