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
        return $getPipelineSettlementsIntroducerAggregate
            ->__invoke(
                inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                filterType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
                introducerGroups: $request->introducerGroups(
                    user: $request->authenticatedUser(),
                    introducerType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
                    introducerGroupIds: $request->collect('introducerGroupIds')
                ) ?: collect(),
                lastMonth: $request->boolean('lastMonth')
            )
            ->map(PipelineIntroducerAggregatedRowData::fromResult(...))
            ->values()
            ->all();
    }
}
