<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Jobs\PublishInsight;
use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Contracts\FamResource;
use App\Models\Model;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final readonly class PublishInsights
{
    /**
     * @param \Illuminate\Support\Collection<array-key, covariant \App\Insights\Enums\InsightType> $for
     */
    public function __invoke(
        CanHaveInsights&FamResource $to,
        DataSource $from,
        Collection $for,
        Model $withDataFrom,
    ): void {
        if (is_null($to->application)) {
            throw new InvalidArgumentException(sprintf('Application is not set for %s we are attempting to create insights for', $to::class));
        }

        $for
            ->unique()
            ->each(fn (InsightType $insightType) => PublishInsight::dispatch(
                to: $to,
                from: $from,
                for: $insightType,
                withDataFrom: $withDataFrom,
            ));
    }
}
