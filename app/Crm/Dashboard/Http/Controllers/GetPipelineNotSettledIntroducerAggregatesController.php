<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineNotSettledIntroducerAggregate;
use App\Crm\Dashboard\Data\Responses\PipelineIntroducerAggregatedRowData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

class GetPipelineNotSettledIntroducerAggregatesController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineNotSettledIntroducerAggregate $getPipelineNotSettledIntroducerAggregate,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::from($request->input('introducerType'));

        return $getPipelineNotSettledIntroducerAggregate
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
