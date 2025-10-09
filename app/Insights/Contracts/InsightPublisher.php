<?php

declare(strict_types=1);

namespace App\Insights\Contracts;

use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Model;
use Illuminate\Support\Collection;

/**
 * @template TModel of \App\Models\Model
 * @template TInsight of \App\Insights\Data\Insight
 */
interface InsightPublisher
{
    /**
     * @param  TModel  $model
     * @return \Illuminate\Support\Collection<TInsight>
     */
    public function extract(Model $model): Collection;

    public function supports(DataSource $dataSource, InsightType $insightType): bool;
}
