<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ExpenseData extends Data
{
    public function __construct(
        public Money $paymentAmount,
        public ?Frequency $paymentFrequency,
    ) {
    }

    public static function fromExpense(Expense $expense): self
    {
        return new static(
            paymentAmount: Money::make($expense->payment_amount),
            paymentFrequency: Frequency::whenFilled($expense->payment_frequency),
        );
    }
}
