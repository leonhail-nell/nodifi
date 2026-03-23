<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineSettlements;
use App\Crm\Dashboard\Data\Responses\PipelineExpandedData;
use App\Crm\Dashboard\Data\Responses\PipelineExpandedDealData;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

class GetPipelineSettlementsExpandedController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineSettlements $pipelineSettlements,
    ): PipelineExpandedData {
        $deals = $pipelineSettlements
            ->__invoke(
                inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                forUsers: $request->users(),
                lastMonth: $request->boolean('lastMonth'),
            )
            ->map(PipelineExpandedDealData::fromApplication(...));

        return PipelineExpandedData::fromExpandedDealData($deals);
    }
}
