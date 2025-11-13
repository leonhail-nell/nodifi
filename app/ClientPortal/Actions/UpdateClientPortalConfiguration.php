<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

final readonly class UpdateClientPortalConfiguration
{
    public function __construct(
        private SaveBankStatementRequests $saveBankStatementRequests,
        private CreateOrSyncDocumentCollectionRequest $createOrSyncDocumentCollectionRequest,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<int, \App\ClientPortal\Data\BankStatementInput>  $bankStatementRequests
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $individuals
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $entities
     */
    public function __invoke(
        Application $application,
        Person $person,
        bool $factFindEnabled,
        bool $documentCollectionEnabled,
        Collection $bankStatementRequests,
        Collection $individuals,
        Collection $entities,
    ): Person {
        $this->saveBankStatementRequests->__invoke(
            application: $application,
            person: $person,
            bankStatementRequests: $bankStatementRequests
        );

        $this->createOrSyncDocumentCollectionRequest->__invoke(
            application: $application,
            recipient: $person,
            clientPortalAccessible: $documentCollectionEnabled,
            individuals: $individuals,
            entities: $entities,
        );

        ApplicationUser::with('person')
            ->where('application_id', $application->id)
            ->where('person_id', $person->id)
            ->update([
                'fact_find_enabled' => $factFindEnabled,
            ]);

        return $person->refresh();
    }
}
