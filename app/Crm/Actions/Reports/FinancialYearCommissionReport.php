<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Concerns\FinancialYears;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FinancialYearCommissionReport
{
    use FinancialYears;

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\User>|null  $brokers
     * @return array<array{0: string, 1: array<array{0: string, 1: float}>}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $brokers = null,
        ?Collection $introducerGroups = null,
        bool $groupByIntroducer = false,
    ) {
        $thisFinancialYear = DB::table('applications')
            // Filters.
            ->where('applications.group_id', $brokerGroup->id)
            ->when(! $groupByIntroducer, fn ($q) => $q
                ->leftJoin('leads', 'leads.application_id', '=', 'applications.id')
            )
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
            ->when(! is_null($introducerGroups), fn ($q) => $q
                ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
                ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
                ->whereIn('introducer_groups.id', $introducerGroups?->pluck('id'))
            )
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                self::startOfFinancialYear(now()),
                self::endOfFinancialYear(now()),
            ])

            // Grouping.
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            // Commission is ex. GST.
            ->selectRaw($groupByIntroducer
                ? 'DATE_FORMAT(applications.settlement_date, "%b") as month, SUM(loans.actual_broker_fee + loans.actual_lender_rebate + loans.actual_broker_commission_inc_gst) / 11 * 10 as amount, introducer_groups.name as source'
                : 'DATE_FORMAT(applications.settlement_date, "%b") as month, SUM(loans.actual_broker_fee + loans.actual_lender_rebate + loans.actual_broker_commission_inc_gst) / 11 * 10 as amount, leads.source as source'
            )
            ->groupByRaw('month, source')
            ->get();

        $lastFinancialYear = DB::table('applications')
            // Filters.
            ->where('applications.group_id', $brokerGroup->id)
            ->when(! $groupByIntroducer, fn ($q) => $q
                ->leftJoin('leads', 'leads.application_id', '=', 'applications.id')
            )
            ->when(filled($brokers), fn ($q) => $q->whereIn('applications.owner_user_id', $brokers?->pluck('id')))
            ->when(! is_null($introducerGroups), fn ($q) => $q
                ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
                ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
                ->whereIn('introducer_groups.id', $introducerGroups?->pluck('id'))
            )
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                self::startOfFinancialYear(now()->subYear()),
                self::endOfFinancialYear(now()->subYear()),
            ])

            // Grouping.
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            // Commission is ex. GST.
            ->selectRaw('DATE_FORMAT(applications.settlement_date, "%b") as month, SUM(loans.actual_broker_fee + loans.actual_lender_rebate + loans.actual_broker_commission_inc_gst) / 11 * 10 as amount, "Last Financial Year" as source')
            ->groupByRaw('month, source')
            ->get();

        return collect(['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'])
            ->mapToGroups(fn ($month) => [
                $month => $thisFinancialYear
                    ->filter(fn ($value) => $value->month === $month)
                    ->concat($lastFinancialYear->filter(fn ($value) => $value->month === $month))
                    ->values(),
            ])
            ->map(fn ($values) => $values
                ->flatten()
                ->groupBy(fn ($value) => $value->source ?: 'No Lead Source')
                ->map->sum('amount')
                ->map(fn ($value, $key) => [$key, $value])
                ->values()
            )
            ->map(fn ($value, $key) => [$key, $value->toArray()])
            ->values()
            ->toArray();
    }
}
