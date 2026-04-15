<?php

declare(strict_types=1);

namespace App\Models\Application\Contracts;

use App\Models\Application\Insight;
use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<Insight> $insights
 *
 * @phpstan-require-extends Model
 */
interface CanHaveInsights
{
    public function insights(): MorphMany;
}
