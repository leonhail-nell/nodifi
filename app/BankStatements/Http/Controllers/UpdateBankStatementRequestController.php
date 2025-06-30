<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Requests\UpdateBankStatementRequest;
use App\BankStatements\Notifications\BankStatementsRequested;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;

final readonly class UpdateBankStatementRequestController
{
    public function __invoke(
        UpdateBankStatementRequest $request,
        Application $application,
        BankStatementRequest $bankStatementRequest,
    ) {
        $bankStatementRequest->forPeriod(StatementPeriod::from((int) $request->input('statementPeriod')));

        if ($request->input('requestType') === RequestType::BusinessEntity->value) {
            $bankStatementRequest
                ->withBusinessSubject($application->businesses()->findOrFail($request->input('business')));
        }

        if ($request->input('requestType') === RequestType::Individual->value) {
            $bankStatementRequest
                ->withIndividualSubjects($request->collect('individuals'));
        }

        if ($request->boolean('notifyRecipient')) {
            $bankStatementRequest
                ->recipient
                ?->notify(new BankStatementsRequested($bankStatementRequest));
        }

        return response()->noContent();
    }
}
