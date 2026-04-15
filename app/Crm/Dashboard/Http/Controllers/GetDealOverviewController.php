<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\DealOverviewReport;
use App\Crm\Actions\Reports\NewDealsReport;
use App\Crm\Dashboard\Data\Responses\DealOverviewData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetDealOverviewRequest;
use App\Data\Charts\CategoricalData;

final readonly class GetDealOverviewController
{
    public function __invoke(
        GetDealOverviewRequest $request,
        NewDealsReport $newDealsReport,
        DealOverviewReport $dealOverviewReport,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::tryFromNull($request->input('introducerType'));

        $group = $user->defaultGroupOrFail();
        $from = $request->dateOrFail('from');
        $to = $request->dateOrFail('to');
        $brokers = $request->brokers(
            user: $user,
            userIds: $request->collect('userIds'),
            introducerFilterType: $introducerFilterType,
        );
        $introducerGroups = $request->introducerGroups(
            user: $user,
            introducerType: $introducerFilterType,
            introducerGroupIds: $request->collect('introducerGroupIds'),
        );

        return new DealOverviewData(
            newDeals: CategoricalData::fromTuples($newDealsReport->__invoke(
                brokerGroup: $group,
                from: $from,
                to: $to,
                brokers: $brokers,
                introducerGroups: $introducerGroups,
                groupByIntroducer: $request->boolean('groupByIntroducer'),
            )),
            dealOverview: CategoricalData::fromTuples($dealOverviewReport->__invoke(
                brokerGroup: $group,
                from: $from,
                to: $to,
                brokers: $brokers,
                introducerGroups: $introducerGroups,
            )),
        );
    }
}
