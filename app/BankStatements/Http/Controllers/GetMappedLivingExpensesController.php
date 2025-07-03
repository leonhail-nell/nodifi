<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Data\Responses\MappableBankStatementRequestData;
use App\BankStatements\Data\Responses\MappedLivingExpenseData;
use App\BankStatements\Data\Responses\MappedLivingExpensesData;
use App\BankStatements\Http\Requests\GetMappedLivingExpensesRequest;
use App\Models\Application\Application;

class GetMappedLivingExpensesController
{
    public function __invoke(
        GetMappedLivingExpensesRequest $request,
        Application $application,
    ) {
        $mappableBankStatements = $application
            ->bankStatementRequests()
            ->with('callbacks')
            ->whereCallbackExists()
            ->orderByDesc('created_at')
            ->get();

        $includedInMappedData = $mappableBankStatements
            ->filter(fn ($bankStatement) => $request->collect('bankStatementRequests')->contains($bankStatement->id))
            ->values();

        return new MappedLivingExpensesData(
            mappableRequests: $mappableBankStatements
                ->map(MappableBankStatementRequestData::fromBankStatement(...))
                ->all(),
            mappedLivingExpenses: MappedLivingExpenseData::fromBankStatementRequests($includedInMappedData),
        );
    }
}
