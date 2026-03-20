<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineNotSettledAggregate;
use App\Crm\Dashboard\Data\Responses\PipelineAggregatedRowData;
use App\Crm\Dashboard\Http\Requests\GetPipelineSettlementsRequest;

class GetPipelineNotSettledAggregatesController
{
    public function __invoke(
        GetPipelineSettlementsRequest $request,
        GetPipelineNotSettledAggregate $getPipelineNotSettledAggregate,
    ): array {
        return $getPipelineNotSettledAggregate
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
