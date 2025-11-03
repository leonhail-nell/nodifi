<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InsightData;
use App\Insights\Http\Requests\GetInsightsRequest;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class GetInsightsController
{
    public function __invoke(
        GetInsightsRequest $request,
        Application $application,
    ): Collection {
        return $application
            ->insights()
            ->excludeOldAddressInsights()
            ->when(filled($request->array('type')), fn ($query) => $query->whereIn('type', $request->array('type')))
            ->get()
            ->map(InsightData::fromInsight(...))
            ->values();
    }
}
