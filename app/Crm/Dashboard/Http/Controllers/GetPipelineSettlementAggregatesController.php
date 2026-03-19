<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\PipelineSettlementsAggregate;
use App\Crm\Dashboard\Data\Responses\PipelineAggregatedRowData;
use App\Crm\Dashboard\Http\Requests\GetPipelineSettlementsRequest;

class GetPipelineSettlementAggregatesController
{
    public function __invoke(
        GetPipelineSettlementsRequest $request,
        PipelineSettlementsAggregate $pipelineSettlementsAggregate,
    ) {
        return $pipelineSettlementsAggregate
            ->__invoke(
                inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                forUsers: $request->users(),
                lastMonth: $request->boolean('lastMonth')
            )
            ->map(PipelineAggregatedRowData::fromResult(...))
            ->values()
            ->all();
    }
}
