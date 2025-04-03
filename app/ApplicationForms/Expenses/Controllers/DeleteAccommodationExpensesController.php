<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use Illuminate\Validation\ValidationException;

final readonly class DeleteAccommodationExpensesController
{
    public function __invoke(
        Application $application,
        Expense $expense,
    ) {
        throw_unless(
            is_null($expense->kind_id) || $expense->isAccommodationExpense(),
            ValidationException::withMessages([
                'expense' => 'Cannot update expense of this kind.',
            ])
        );

        $expense->delete();

        return response()->noContent();
    }
}
