<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineNotSettled;
use App\Crm\Dashboard\Data\Responses\PipelineExpandedData;
use App\Crm\Dashboard\Data\Responses\PipelineExpandedDealData;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

class GetPipelineNotSettledExpandedController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineNotSettled $pipelineNotSettled,
    ) {
        $deals = $pipelineNotSettled
            ->__invoke(
                inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                forUsers: $request->users(),
                lastMonth: $request->boolean('lastMonth'),
            )
            ->map(PipelineExpandedDealData::fromApplication(...));

        return PipelineExpandedData::fromExpandedDealData($deals);
    }
}
