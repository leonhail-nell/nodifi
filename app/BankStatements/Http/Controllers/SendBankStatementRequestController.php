<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Actions\CreateBankStatementRequest;
use App\BankStatements\Data\ExistingRequestData;
use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Requests\SendBankStatementRequest;
use App\Models\Application\Application;

final readonly class SendBankStatementRequestController
{
    public function __invoke(
        SendBankStatementRequest $request,
        Application $application,
        CreateBankStatementRequest $createBankStatementRequest,
    ) {
        return ExistingRequestData::fromBankStatementRequest($createBankStatementRequest->__invoke(
            recipient: $application->people()->findOrFail($request->input('recipient')),
            statementPeriod: StatementPeriod::from($request->integer('statementPeriod')),
            requestType: RequestType::from($request->input('requestType')),
            business: $application->businesses()->find($request->input('business')),
            individuals: $application->people()->whereIn('id', $request->input('individuals', []))->get(),
            sendToPhone: $request->input('sendToPhone'),
            application: $application,
        ));
    }
}
