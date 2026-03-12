<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\DealOverviewReport;
use App\Crm\Actions\Reports\NewDealsReport;
use App\Crm\Dashboard\Data\Responses\DealOverviewData;
use App\Crm\Dashboard\Http\Requests\GetDealOverviewRequest;
use App\Data\Charts\CategoricalData;
use App\User;

final readonly class GetDealOverviewController
{
    public function __invoke(
        GetDealOverviewRequest $request,
        NewDealsReport $newDealsReport,
        DealOverviewReport $dealOverviewReport,
    ) {
        $user = $request->authenticatedUser();

        $brokers = $request->filled('userIds')
            ? User::query()
                ->accessible($user)
                ->whereIn('id', $request->input('userIds'))
                ->get()
            : null;

        $group = $user->defaultGroupOrFail();
        $from = $request->dateOrFail('from');
        $to = $request->dateOrFail('to');

        return new DealOverviewData(
            newDeals: CategoricalData::fromTuples($newDealsReport->__invoke(
                brokerGroup: $group,
                from: $from,
                to: $to,
                brokers: $brokers,
            )),
            dealOverview: CategoricalData::fromTuples($dealOverviewReport->__invoke(
                brokerGroup: $group,
                from: $from,
                to: $to,
                brokers: $brokers,
            )),
        );
    }
}
