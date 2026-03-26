<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Group;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NewDealsReport
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\User>|null  $brokers
     * @return array<array{0: string, 1: float}>
     */
    public function __invoke(
        Group $brokerGroup,
        CarbonInterface $from,
        CarbonInterface $to,
        ?Collection $brokers = null,
    ) {
        $result = DB::table('applications')
            ->where('group_id', $brokerGroup->id)
            ->whereBetween('applications.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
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
