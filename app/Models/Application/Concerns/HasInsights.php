<?php

declare(strict_types=1);

namespace App\Models\Application\Concerns;

use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Insight;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @phpstan-require-implements CanHaveInsights
 */
trait HasInsights
{
    /**
     * @return MorphMany<Insight, $this>
     */
    public function insights(): MorphMany
    {
        return $this->morphMany(Insight::class, 'for');
    }
}
