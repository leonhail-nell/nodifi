<?php

declare(strict_types=1);

namespace App\Models\Application\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read \Illuminate\Support\Collection<\App\Models\Application\Insight> $insights
 *
 * @phpstan-require-extends \App\Models\Model
 */
interface CanHaveInsights
{
    public function insights(): MorphMany;
}
