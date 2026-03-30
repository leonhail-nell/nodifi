<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\ActiveDealsReport;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetActiveDealsRequest;
use App\Data\Charts\CategoricalData;
use App\User;

final readonly class GetActiveDealsController
{
    public function __invoke(
        GetActiveDealsRequest $request,
        ActiveDealsReport $activeDealsReport,
    ) {
        $brokers = $request->filled('userIds')
            ? User::query()
                ->accessible($request->authenticatedUser())
                ->whereIn('id', $request->input('userIds'))
                ->get()
            : null;

        return CategoricalData::fromTuples($activeDealsReport->__invoke(
            brokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
            brokers: $brokers,
            introducerGroups: $request->introducerGroups(
                user: $request->authenticatedUser(),
                introducerType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
                introducerGroupIds: $request->collect('introducerGroupIds')
            ),
            groupByIntroducer: $request->boolean('groupByIntroducer'),
        ));
    }
}
