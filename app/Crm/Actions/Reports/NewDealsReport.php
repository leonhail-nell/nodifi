<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Crm\Dashboard\Concerns\GroupsResults;
use App\Models\Application\Group;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NewDealsReport
{
    use GroupsResults;

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\User>|null  $brokers
     * @return array<array{0: string, 1: float}>
     */
    public function __invoke(
        Group $brokerGroup,
        CarbonInterface $from,
        CarbonInterface $to,
        ?Collection $brokers = null,
        ?Collection $introducerGroups = null,
        bool $groupByIntroducer = false,
    ) {
        $result = DB::table('applications')
            ->where('group_id', $brokerGroup->id)
            ->whereBetween('applications.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
            ->when(! is_null($introducerGroups), fn (Builder $q) => $q
                ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
                ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
                ->whereIn('introducer_groups.id', $introducerGroups?->pluck('id'))
            )
            ->leftJoin('leads', 'leads.application_id', '=', 'applications.id')
            ->selectRaw($groupByIntroducer
                ? 'count(*) as application_count, introducer_groups.id as category'
                : 'count(*) as application_count, leads.source as category'
            )
            ->groupByRaw('category')
            ->orderByDesc('application_count')
            ->get();

        return $groupByIntroducer
            ? $this->resultsByIntroducer($result)
            : $this->resultsByLeadSource($result);
    }
}
