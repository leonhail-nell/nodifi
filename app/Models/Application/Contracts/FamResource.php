<?php

declare(strict_types=1);

namespace App\Models\Application\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Application\Application|null $application
 */
interface FamResource
{
    public function application(): BelongsTo;
}
