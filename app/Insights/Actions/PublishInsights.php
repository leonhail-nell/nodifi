<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Jobs\PublishInsight;
use App\Models\Application\Application;
use App\Models\Model;
use Illuminate\Support\Collection;

final readonly class PublishInsights
{
    /** @param \Illuminate\Support\Collection<array-key, covariant \App\Insights\Enums\InsightType> $for */
    public function __invoke(
        Application $toApplication,
        DataSource $from,
        Collection $for,
        Model $with,
    ): void {
        $for
            ->unique()
            ->each(fn (InsightType $insightType) => PublishInsight::dispatch(
                toApplication: $toApplication,
                from: $from,
                for: $insightType,
                with: $with,
            ));
    }
}
