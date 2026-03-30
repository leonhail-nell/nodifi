<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Crm\Dashboard\Concerns\GroupsResults;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ActiveDealsReport
{
    use GroupsResults;

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\User>  $brokers
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Group>  $introducerGroups
     * @return array<array{0: string, 1: int}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $brokers = null,
        ?Collection $introducerGroups = null,
        bool $groupByIntroducer = false,
    ) {
        $result = DB::table('applications')
            ->where('group_id', $brokerGroup->id)
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
            ->leftJoin('users', 'users.id', 'applications.referred_by_id')
            ->leftJoin('groups as introducers', 'introducers.id', 'users.default_group_id')
            ->leftJoin('leads', 'leads.application_id', '=', 'applications.id')
            ->when(! is_null($introducerGroups), fn ($q) => $q
                ->whereIn('introducers.id', $introducerGroups?->pluck('id'))
            )
            ->whereNotIn('status', [ApplicationStatus::closedLost(), ApplicationStatus::closedWon()])
            ->selectRaw($groupByIntroducer
                ? 'count(*) as application_count, introducers.id as category'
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
