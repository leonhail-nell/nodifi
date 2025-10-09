<?php

declare(strict_types=1);

namespace App\Insights\Contracts;

use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\Insight;
use App\Models\Model;
use Illuminate\Support\Collection;

/**
 * @template TModel of \App\Models\Model
 * @template TInsight of \App\Insights\Data\Insight
 */
interface InsightPublisher
{
    /**
     * Extracts data from the model and creates Insight model instances from it;
     * however, these are not yet persisted to the database.
     *
     * @param  TModel  $model
     * @return \Illuminate\Support\Collection<TInsight>
     */
    public function extract(Model $model): Collection;

    /**
     * Takes the newly persisted Insight model and then performs some action.
     *
     * For example, if this is a Credit Score Insight, we can automatically apply the
     * credit score to the `Person` model.
     */
    public function apply(Insight $insight): void;

    public function supports(DataSource $dataSource, InsightType $insightType): bool;
}
