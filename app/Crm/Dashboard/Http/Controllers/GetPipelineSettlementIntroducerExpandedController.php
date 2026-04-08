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
        $deals = $getPipelineSettlementsIntroducerExpanded->__invoke(
            inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
            filterType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
            introducerGroups: $request->introducerGroups(
                user: $request->authenticatedUser(),
                introducerType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
                introducerGroupIds: $request->collect('introducerGroupIds'),
            ) ?: collect(),
            lastMonth: $request->boolean('lastMonth'),
        );

        return PipelineIntroducerExpandedData::fromExpandedDealData($deals);
    }
}
