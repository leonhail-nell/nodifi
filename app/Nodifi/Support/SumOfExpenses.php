<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Models\Application\Expense;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

/**
 * @method static self make(\Illuminate\Support\Collection<array-key, \App\Models\Application\Expense $expenses)
 */
class SumOfExpenses
{
    use Makeable;

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>
     */
    public function __construct(
        private Collection $expenses,
    ) {
    }

    public function monthlyAccommodationExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
        ]);
    }

    public function monthlyHouseholdExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
            ExpenseKind::livingExpenses(),
        ]);

    }

    private function toMonthly(array $expenseKinds): float
    {

        return $this->expenses->filter(fn (Expense $expense) => in_array($expense->kind_id, $expenseKinds)
        )->bcsum(fn (Expense $expense) => NormalisePaymentFrequency::make(
            Frequency::tryFrom($expense->payment_frequency),
            $expense->payment_amount ?: 0,
        )->toMonthly());
    }

}
