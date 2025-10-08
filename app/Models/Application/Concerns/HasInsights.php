<?php

declare(strict_types=1);

namespace App\Models\Application\Concerns;

use App\Models\Application\Insight;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @phpstan-require-implements \App\Models\Application\Contracts\CanHaveInsights
 */
trait HasInsights
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Insight, $this>
     */
    public function insights(): MorphMany
    {
        return $this->morphMany(Insight::class, 'for');
    }
}
