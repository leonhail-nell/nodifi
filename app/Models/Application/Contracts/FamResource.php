<?php

declare(strict_types=1);

namespace App\Models\Application\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Application\Application|null $application
 *
 * @phpstan-require-extends \App\Models\Model
 */
interface FamResource
{
    public function application(): BelongsTo;
}
