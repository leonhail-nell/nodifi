<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ActiveDealsReport
{
    /**
     * @return array<array{0: string, 1: int}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $brokers = null,
    ) {
        $result = DB::table('applications')
            ->where('group_id', $brokerGroup->id)
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
            ->whereNotIn('status', [ApplicationStatus::closedLost(), ApplicationStatus::closedWon()])
            ->leftJoin('leads', 'leads.application_id', '=', 'applications.id')
            ->select(DB::raw('count(*) as application_count, leads.source as source'))
            ->groupBy('source')
            ->orderByDesc('application_count')
            ->get();

        return $result
            ->map(fn ($row) => [
                $row->source ?: 'No Lead Source',
                $row->application_count,
            ])
            ->values()
            ->all();
    }
}
