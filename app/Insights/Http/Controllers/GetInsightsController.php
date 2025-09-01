<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InsightData;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class GetInsightsController
{
    public function __invoke(Application $application): Collection
    {
        return $application
            ->insights
            ->map(InsightData::fromInsight(...))
            ->values();
    }
}
