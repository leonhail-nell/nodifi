<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Concerns;

use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;

trait FiltersExpenses
{
    private function isAccommodationExpense(Expense $expense): bool
    {
        return in_array($expense->kind_id, [
            Kinds\Expense::boarder()->value,
            Kinds\Expense::employerProvided()->value,
            Kinds\Expense::livingWithParents()->value,
            Kinds\Expense::renterAgent()->value,
            Kinds\Expense::renterPrivate()->value,
        ]);
    }
}
