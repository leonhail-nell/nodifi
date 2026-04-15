<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineSettlementsIntroducerExpanded;
use App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

final readonly class GetPipelineSettlementIntroducerExpandedController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineSettlementsIntroducerExpanded $getPipelineSettlementsIntroducerExpanded,
    ): PipelineIntroducerExpandedData {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::from($request->input('introducerType'));

        $deals = $getPipelineSettlementsIntroducerExpanded->__invoke(
            inBrokerGroup: $user->defaultGroupOrFail(),
            filterType: $introducerFilterType,
            introducerGroups: $request->introducerGroups(
                user: $user,
                introducerType: $introducerFilterType,
                introducerGroupIds: $request->collect('introducerGroupIds'),
            ) ?: collect(),
            lastMonth: $request->boolean('lastMonth'),
            user: $user,
        );

        return PipelineIntroducerExpandedData::fromExpandedDealData($deals);
    }
}
