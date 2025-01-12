<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\ApplicationForms\Expenses\Requests\UpdateLivingExpenseRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\PartTree;

class UpdateLivingExpenseController
{
    public function __invoke(
        UpdateLivingExpenseRequest $request,
        Application $application,
        UpdateLivingExpenses $updateLivingExpenses,
    ) {
        $expense = $application->expenses->first->isLivingExpense();

        if (! $expense) {
            $application->expenses()->save($expense = Expense::make([
                'kind_id' => (string) Kinds\Expense::livingExpenses(),
            ]));

            $expense->people()->sync(PartTree::make($application)->people()->pluck('id'));
        }

        return LivingExpenseData::fromExpense(
            $updateLivingExpenses(
                $expense,
                ...$request->toLivingExpenses()->toArray()
            )
        );
    }
}
