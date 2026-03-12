<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DealOverviewReport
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
        // All these fees in the database are stored inclusive of GST.
        $result = DB::table('applications')
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            ->where('group_id', $brokerGroup->id)
            ->where('status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [$from->startOfDay(), $to->endOfDay()])
            ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))
            ->selectRaw('COUNT(*) as settled, SUM(loans.actual_total_amount_financed) as amount_financed, SUM(loans.actual_broker_fee + loans.actual_lender_rebate + loans.actual_broker_commission_inc_gst) / 11 * 10 as commission')
            ->first();

        return [
            ['Settled', (float) $result?->settled],
            ['Amount Financed', (float) $result?->amount_financed],
            ['Commission', (float) $result?->commission],
        ];
    }
}
