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
            'callback',
            'individuals',
            'businesses',
        ])
            ->whereHas('callback')
            ->whereHas('individuals', fn ($query) => $query->whereIn('id', $people->map->id))
            ->orWhereHas('businesses', fn ($query) => $query->whereIn('id', $businesses->map->id))
            ->get()
            ->map(InsightsData::fromBankStatementRequest(...));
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
