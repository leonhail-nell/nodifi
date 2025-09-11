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
interface InsightProcessor
{
    public DataSource $dataSource {
        get;
    }

    public InsightType $insightType {
        get;
    }

    /**
     * @param  TModel  $model
     * @return \Illuminate\Support\Collection<TInsight>
     */
    public function process(Model $model): Collection;
}
