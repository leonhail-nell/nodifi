<?php

declare(strict_types=1);

namespace App\Jobs\Concerns;

use App\Tenant;
use Illuminate\Support\Collection;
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
            ->when(tenant(), fn (Collection $tags, Tenant $tenant) => $tags->push("App\Tenant:{$tenant->id}"))
            ->collapse()
            ->unique()
            ->filter()
            ->all();
    }
}
