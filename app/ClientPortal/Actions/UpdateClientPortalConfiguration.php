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
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<int, \App\ClientPortal\Data\BankStatementInput>  $bankStatementRequests
     */
    public function __invoke(Application $application, Person $person, bool $factFindEnabled, Collection $bankStatementRequests): Person
    {
        $this->saveBankStatementRequests->__invoke(
            application: $application,
            person: $person,
            bankStatementRequests: $bankStatementRequests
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
