<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineSettlementsAggregate;
use App\Crm\Dashboard\Data\Responses\PipelineAggregatedRowData;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;

class GetPipelineSettlementAggregatesController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineSettlementsAggregate $getPipelineSettlementsAggregate,
    ) {
        return $getPipelineSettlementsAggregate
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
