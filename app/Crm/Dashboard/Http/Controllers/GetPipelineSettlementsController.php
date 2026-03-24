<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\GetPipelineSettlements;
use App\Crm\Dashboard\Data\Responses\PipelineRowData;
use App\Crm\Dashboard\Http\Requests\GetPipelineRequest;
use App\Models\Application\Application;

class GetPipelineSettlementsController
{
    public function __invoke(
        GetPipelineRequest $request,
        GetPipelineSettlements $getPipelineSettlements,
    ) {
        return $getPipelineSettlements
            ->__invoke(
                inBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                forUsers: collect([$request->authenticatedUser()]),
                lastMonth: $request->boolean('lastMonth')
            )
            ->sortByDesc(fn (Application $application) => $application->settlement_date)
            ->take(5)
            ->map(PipelineRowData::fromApplication(...))
            ->values()
            ->all();
    }
}
