<?php

declare(strict_types=1);

namespace App\BankStatements\Actions;

use App\BankStatements\Data\Responses\InsightsData;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

class CollectInsights
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Person>  $people
     * @return \Illuminate\Support\Collection<\App\BankStatements\Data\Responses\InsightsData>
     */
    public function __invoke(
        Collection $people,
        Collection $businesses,
    ) {
        return BankStatementRequest::with([
            'callbacks',
            'individuals',
            'businesses',
        ])
            ->whereCallbackExists()
            ->whereHasSubjects($people->merge($businesses))
            ->get()
            ->sortByDesc('created_at')
            ->map(InsightsData::fromBankStatementRequest(...))
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\BankStatements\Data\Responses\InsightsData>
     */
    public function forPerson(Person $person): Collection
    {
        return $this->__invoke(
            people: collect([$person]),
            businesses: collect()
        );
    }

    /**
     * @return \Illuminate\Support\Collection<\App\BankStatements\Data\Responses\InsightsData>
     */
    public function forApplication(Application $application): Collection
    {
        return $this->__invoke(
            people: $application->peopleOnPartTree(),
            businesses: $application->businessesOnPartTree(),
        );
    }
}
