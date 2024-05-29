<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ExpenseData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public Money $amount,
        public Frequency $frequency,
        public Money $monthlyAmount,
    ) {
    }

    public static function fromExpense(Expense $expense): self
    {
        return new static(
            id: $expense->id,
            kind: KindData::fromKind($expense->kind),
            amount: Money::make($expense->payment_amount ?: 0),
            frequency: Frequency::from($expense->payment_frequency),
            monthlyAmount: $expense->monthly_amount
        );
    }
}
