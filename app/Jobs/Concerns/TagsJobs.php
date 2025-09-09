<?php

declare(strict_types=1);

namespace App\Jobs\Concerns;

use Laravel\Horizon\Tags;

trait TagsJobs
{
    /**
     * @return array<int, string>
     */
    public function tags(): array
    {
        return Tags::modelsFor(Tags::targetsFor($this))
            ->map(fn ($model) => sprintf('%s:%s', get_class($model), $model->getKey()))
            ->collapse()
            ->unique()
            ->filter()
            ->all();
    }
}
