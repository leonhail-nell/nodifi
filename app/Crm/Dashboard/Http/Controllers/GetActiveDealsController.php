<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\ActiveDealsReport;
use App\Crm\Dashboard\Http\Requests\GetActiveDealsRequest;
use App\Data\Charts\CategoricalData;
use App\Models\Application\Group;
use App\User;

final readonly class GetActiveDealsController
{
    public function __invoke(
        GetActiveDealsRequest $request,
        ActiveDealsReport $activeDealsReport,
    ) {
        $user = $request->authenticatedUser();

        $brokers = $request->filled('userIds')
            ? User::query()
                ->accessible($user)
                ->whereIn('id', $request->input('userIds'))
                ->get()
            : null;

        $introducerGroups = $request->filled('introducerGroupIds')
            ? Group::query()
                ->accessible($user)
                ->whereIn('id', $request->input('introducerGroupIds'))
                ->get()
            : null;

        return CategoricalData::fromTuples($activeDealsReport->__invoke(
            brokerGroup: $user->defaultGroupOrFail(),
            brokers: $brokers,
            introducerGroups: $introducerGroups,
            groupByIntroducer: $request->boolean('groupByIntroducer'),
        ));
    }
}
