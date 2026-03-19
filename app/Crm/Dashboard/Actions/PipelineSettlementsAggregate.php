<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Data\PipelineAggregateResult;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use stdClass;

final readonly class PipelineSettlementsAggregate
{
    /**
     * @param  \Illuminate\Support\Collection<\App\User>  $forUsers
     * @return \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\PipelineAggregateResult>
     */
    public function __invoke(
        Group $inBrokerGroup,
        Collection $forUsers,
        bool $lastMonth = false,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonth() : Date::now();

        return DB::table('applications')
            ->where('applications.group_id', $inBrokerGroup->id)
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereNull('applications.archived_at')
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth()->startOfDay(),
                $inMonth->endOfMonth()->endOfDay(),
            ])
            ->when(
                $forUsers->isNotEmpty(),
                fn (Builder $query) => $query
                    ->whereIn('applications.owner_user_id', $forUsers->pluck('id'))
            )
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            ->leftJoin('users', 'users.id', '=', 'applications.owner_user_id')
            ->select('applications.owner_user_id as broker_id')
            ->selectRaw('COALESCE(users.name, \'\') as broker_name')
            ->selectRaw('SUM(loans.actual_broker_fee) as origination_fee')
            ->selectRaw('SUM(loans.actual_lender_rebate) as lender_rebate')
            ->selectRaw('SUM(loans.actual_broker_commission_inc_gst) as brokerage')
            ->selectRaw('SUM(loans.actual_broker_commission_inc_gst + loans.actual_broker_fee + loans.actual_lender_rebate) as total_commission')
            ->selectRaw('COUNT(*) as records')
            ->groupBy('applications.owner_user_id')
            ->groupByRaw('COALESCE(users.name, \'\')')
            ->get()
            ->map(fn (stdClass $record) => new PipelineAggregateResult(
                brokerId: (string) $record->broker_id,
                brokerName: $record->broker_name,
                originationFee: Money::make($record->origination_fee),
                lenderRebate: Money::make($record->lender_rebate),
                brokerage: Money::make($record->brokerage),
                totalCommission: Money::make($record->total_commission),
                records: $record->records
            ));
    }
}
