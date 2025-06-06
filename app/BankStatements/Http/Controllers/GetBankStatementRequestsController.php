<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Data\RecipientData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

final readonly class GetBankStatementRequestsController
{
    /**
     * @return \Illuminate\Support\Collection<\App\BankStatements\Data\RecipientData>
     */
    public function __invoke(
        Application $application,
    ): Collection {
        return $application
            ->peopleOnPartTree()
            ->map(fn (Person $person) => RecipientData::fromPerson($person))
            ->sortBy('name')
            ->values();
    }
}
