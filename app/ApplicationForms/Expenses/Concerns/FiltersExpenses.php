<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Concerns;

use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;

trait FiltersExpenses
{
    private static function isRenterPrivateExpense(Expense $expense): bool
    {
        return $expense->kind_id === Kinds\Expense::renterPrivate()->value;
    }

    private static function isRenterAgentExpense(Expense $expense): bool
    {
        return $expense->kind_id === Kinds\Expense::renterAgent()->value;
    }

    private static function isBoarderExpense(Expense $expense): bool
    {
        return $expense->kind_id === Kinds\Expense::boarder()->value;
    }

    private static function isEmployerProvidedExpense(Expense $expense): bool
    {
        return $expense->kind_id === Kinds\Expense::employerProvided()->value;
    }

    private static function isLivingWithParentsExpense(Expense $expense): bool
    {
        return $expense->kind_id === Kinds\Expense::livingWithParents()->value;
    }

    private static function isAccommodationExpense(Expense $expense): bool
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
