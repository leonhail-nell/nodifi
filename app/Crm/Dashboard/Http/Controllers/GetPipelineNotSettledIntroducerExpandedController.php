<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineNotSettledIntroducerExpanded;
use App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

final readonly class GetPipelineNotSettledIntroducerExpandedController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineNotSettledIntroducerExpanded $getPipelineNotSettledIntroducerExpanded,
    ): PipelineIntroducerExpandedData {
        $deals = $getPipelineNotSettledIntroducerExpanded->__invoke(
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
