<?php

declare(strict_types=1);

namespace App\Models\Application\Contracts;

use App\Models\Application\Application;
use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read Application|null $application
 *
 * @phpstan-require-extends Model
 */
interface FamResource
{
    public function application(): BelongsTo;
}
