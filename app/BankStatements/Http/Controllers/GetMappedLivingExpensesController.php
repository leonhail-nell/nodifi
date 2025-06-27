<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Data\Responses\MappedLivingExpenseData;
use App\BankStatements\Http\Requests\GetMappedLivingExpensesRequest;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;

class GetMappedLivingExpensesController
{
    public function __invoke(
        GetMappedLivingExpensesRequest $request,
        Application $application,
    ) {
        $people = $request->has('personId')
            ? collect([Person::findOrFail($request->input('personId'))])
            : $application->peopleOnPartTree();

        $bankStatements = BankStatementRequest::query()
            ->whereCallbackExists()
            ->whereHasSubjects($people)
            ->get()
            ->sortByDesc('created_at')
            ->values();

        return $bankStatements->map(
            MappedLivingExpenseData::fromBankStatementRequest(...)
        );
    }
}
