<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineSettlementsIntroducerAggregate;
use App\Crm\Dashboard\Data\Responses\PipelineIntroducerAggregatedRowData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

class GetPipelineSettlementIntroducerAggregatesController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineSettlementsIntroducerAggregate $getPipelineSettlementsIntroducerAggregate,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::from($request->input('introducerType'));

        return $getPipelineSettlementsIntroducerAggregate
            ->__invoke(
                inBrokerGroup: $user->defaultGroupOrFail(),
                filterType: $introducerFilterType,
                introducerGroups: $request->introducerGroups(
                    user: $user,
                    introducerType: $introducerFilterType,
                    introducerGroupIds: $request->collect('introducerGroupIds')
                ) ?: collect(),
                lastMonth: $request->boolean('lastMonth'),
                user: $user,
            )
            ->map(PipelineIntroducerAggregatedRowData::fromResult(...))
            ->values()
            ->all();
    }
}
