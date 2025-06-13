<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\BankStatements\Http\Requests\AutoApplyMappedLivingExpensesRequest;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;

class AutoApplyMappedLivingExpensesController
{
    public function __invoke(
        AutoApplyMappedLivingExpensesRequest $request,
        Application $application,
        UpdateLivingExpenses $updateLivingExpenses,
    ) {
        $people = $request->has('personId')
            ? collect([Person::findOrFail($request->input('personId'))])
            : $application->peopleOnPartTree();

        $livingExpense = $request->has('personId')
            ? $people->first()?->expenses->first->isLivingExpense()
            : $application->expenses->first->isLivingExpense();

        if (is_null($livingExpense)) {
            $application->expenses()->save($livingExpense = Expense::make([
                'kind_id' => (string) Kinds\Expense::livingExpenses(),
            ]));

            $livingExpense->people()->sync($people);
        }

        $bankStatement = BankStatementRequest::query()
            ->whereCallbackExists()
            ->whereHasSubjects($people)
            ->latest()
            ->first();

        if (filled($bankStatement)) {
            $updateLivingExpenses(
                $livingExpense,
                ...LivingExpense::fromBankStatementRequest($bankStatement),
            );
        }

        return response()->noContent();
    }
}
