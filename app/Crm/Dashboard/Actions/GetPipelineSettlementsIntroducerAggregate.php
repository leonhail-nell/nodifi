<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Contracts\PipelineIntroducerAggregateFilter;
use App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineSettlementsIntroducerAggregate implements PipelineIntroducerAggregateFilter
{
    public function __construct(
        private GetPipelineIntroducerAggregate $getPipelineIntroducerAggregate,
    ) {}

    /**
     * @param  Collection<Group>  $introducerGroups
     * @return Collection<PipelineIntroducerAggregateResult>
     */
    public function __invoke(
        Group $inBrokerGroup,
        IntroducerFilterType $filterType,
        Collection $introducerGroups,
        bool $lastMonth = false,
        ?User $user = null,
    ): Collection {
        return $this->getPipelineIntroducerAggregate->__invoke(
            inBrokerGroup: $inBrokerGroup,
            filterType: $filterType,
            introducerGroups: $introducerGroups,
            lastMonth: $lastMonth,
            filter: $this,
            user: $user,
        );
    }

    public function applyToAfxGroups(bool $lastMonth, EloquentBuilder $query): EloquentBuilder
    {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return $query
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ]);
    }

    public function applyToPrivateIntroducers(bool $lastMonth, QueryBuilder $query): QueryBuilder
    {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return $query
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ]);
    }
}
