<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\ActiveDealsReport;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetActiveDealsRequest;
use App\Data\Charts\CategoricalData;

final readonly class GetActiveDealsController
{
    public function __invoke(
        GetActiveDealsRequest $request,
        ActiveDealsReport $activeDealsReport,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::tryFromNull($request->input('introducerType'));

        return CategoricalData::fromTuples($activeDealsReport->__invoke(
            brokerGroup: $user->defaultGroupOrFail(),
            brokers: $request->brokers(
                user: $user,
                userIds: $request->collect('userIds'),
                introducerFilterType: $introducerFilterType
            ),
            introducerGroups: $request->introducerGroups(
                user: $user,
                introducerType: $introducerFilterType,
                introducerGroupIds: $request->collect('introducerGroupIds')
            ),
            groupByIntroducer: $request->boolean('groupByIntroducer'),
        ));
    }
}
