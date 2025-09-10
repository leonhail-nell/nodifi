<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Data\BankStatementInput;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class SaveBankStatementRequests
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\ClientPortal\Data\BankStatementInput>  $bankStatementRequests
     */
    public function __invoke(Application $application, Person $person, Collection $bankStatementRequests): Person
    {
        $bankStatementRequests
            ->filter(fn (BankStatementInput $input) => filled($input->id) && $input->updateRevokeStatus)
            ->each($this->revokeBankStatementRequest(...));

        $bankStatementRequests
            ->filter(fn (BankStatementInput $input) => is_null($input->id))
            ->each(function (BankStatementInput $input) use ($application, $person) {
                match (true) {
                    filled($input->business) => $this->handleCreateBankStatementRequestForBusiness($application, $person, $input->business, $input->statementPeriod),
                    $input->individuals->isNotEmpty() => $this->handleCreateBankStatementRequestForIndividuals($application, $person, $input->individuals, $input->statementPeriod),
                    default => throw new RuntimeException('Invalid subjects provided'),
                };
            });

        return $person->refresh();
    }

    private function revokeBankStatementRequest(BankStatementInput $input): void
    {
        BankStatementRequest::whereKey($input->id)
            ->firstOrFail()
            ->revoke();
    }

    private function handleCreateBankStatementRequestForBusiness(Application $application, Person $person, Business $business, StatementPeriod $statementPeriod): void
    {
        BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod($statementPeriod)
            ->withBusinessSubject($business);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Application\Person>  $individuals
     */
    private function handleCreateBankStatementRequestForIndividuals(Application $application, Person $person, Collection $individuals, StatementPeriod $statementPeriod): void
    {
        BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod($statementPeriod)
            ->withIndividualSubjects($individuals);
    }
}
