<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Models\Application\Expense;
use Illuminate\Support\Str;

class ExpenseObserver
{
    public function created(Expense $expense): void
    {
        if (! config('features.create_living_expense.enabled')) {
            return;
        }

        if (! $expense->isLivingExpense()) {
            return;
        }

        $this->createUpdateLivingExpense($expense);
    }

    public function updated(Expense $expense): void
    {
        if (! config('features.create_living_expense.enabled')) {
            return;
        }

        if (! $expense->isLivingExpense()) {
            return;
        }

        $this->createUpdateLivingExpense($expense);
    }

    private function createUpdateLivingExpense(Expense $expense)
    {
        if (! Str::contains(request()->url(), 'lixi-transaction')) {
            return;
        }

        collect($expense->only($expense->livingExpenseFields()))
            ->map(fn ($_, $field) => LivingExpense::fromExpense($expense, $field))
            ->each(
                fn ($livingExpense) => $expense->livingExpenses()->updateOrCreate(
                    attributes: [
                        'type' => $livingExpense->type,
                    ],
                    values: [
                        'type' => $livingExpense->type,
                        'amount' => $livingExpense->amount,
                        'frequency' => $livingExpense->frequency,
                    ]
                )
            );
    }
}
