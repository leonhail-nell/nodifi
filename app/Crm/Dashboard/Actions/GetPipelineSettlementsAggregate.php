<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Contracts\PipelineAggregateFilter;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineSettlementsAggregate implements PipelineAggregateFilter
{
    public function __construct(
        private GetPipelineAggregate $getPipelineAggregate,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<\App\User>  $forUsers
     * @return \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\PipelineAggregateResult>
     */
    public function __invoke(
        Group $inBrokerGroup,
        Collection $forUsers,
        bool $lastMonth = false,
    ): Collection {
        return $this->getPipelineAggregate->__invoke(
            inBrokerGroup: $inBrokerGroup,
            forUsers: $forUsers,
            lastMonth: $lastMonth,
            filter: $this
        );
    }

    public function apply(bool $lastMonth, Builder $query): Builder
    {
        $inMonth = $lastMonth ? Date::now()->subMonth() : Date::now();

        return $query
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth()->startOfDay(),
                $inMonth->endOfMonth()->endOfDay(),
            ]);
    }
}
