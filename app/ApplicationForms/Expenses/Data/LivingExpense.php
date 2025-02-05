<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data;

use App\Enums\LivingExpenseType;
use App\Models\Application as Models;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;

class LivingExpense
{
    public function __construct(
        public Frequency $frequency,
        public Money $amount,
        public LivingExpenseType $type,
    ) {}

    public static function fromLivingExpense(Models\LivingExpense $livingExpense)
    {
        return new static(
            frequency: $livingExpense->frequency,
            amount: $livingExpense->amount,
            type: $livingExpense->type
        );
    }

    public static function fromExpense(Models\Expense $expense, string $fieldName): self
    {
        return new self(
            frequency: Frequency::monthly(),
            amount: Money::make($expense->$fieldName),
            type: LivingExpenseType::fromExpense($fieldName)
        );
    }
}
