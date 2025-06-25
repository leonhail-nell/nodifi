<?php

declare(strict_types=1);

namespace App\BankStatements\Actions;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Notifications\BankStatementsRequested;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

class CreateBankStatementRequest
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Person>  $individuals
     */
    public function __invoke(
        Person $recipient,
        StatementPeriod $statementPeriod,
        RequestType $requestType,
        Application $application,
        Collection $individuals,
        ?Business $business,
        bool $sendToPhone,
    ): BankStatementRequest {
        $bankStatementRequest = BankStatementRequest::sendToIndividualOnApplication(
            $recipient,
            $application
        )
            ->forPeriod($statementPeriod)
            ->sendViaSms($sendToPhone);

        match (true) {
            $requestType === RequestType::BusinessEntity && filled($business) => $bankStatementRequest->withBusinessSubject($business),
            default => $bankStatementRequest->withIndividualSubjects($individuals),
        };

        return tap(
            $bankStatementRequest,
            fn () => $recipient->notify(new BankStatementsRequested($bankStatementRequest->refresh())),
        );
    }
}
