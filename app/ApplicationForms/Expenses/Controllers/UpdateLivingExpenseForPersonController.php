<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\ApplicationForms\Expenses\Requests\UpdateLivingExpenseRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;

class UpdateLivingExpenseForPersonController
{
    public function __invoke(
        UpdateLivingExpenseRequest $request,
        Application $application,
        Person $person,
        UpdateLivingExpenses $updateLivingExpenses,
    ) {
        /** @var \App\Models\Application\Expense $expense */
        $expense = $person->expenses->first->isLivingExpense() ?: $person->expenses()->save(Expense::make([
            'kind_id' => (string) Kinds\Expense::livingExpenses(),
        ]));

        return LivingExpenseData::fromExpense(
            $updateLivingExpenses(
                $expense,
                ...$request->toLivingExpenses()->toArray()
            )
        );
    }
}
