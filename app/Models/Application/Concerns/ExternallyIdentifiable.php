<?php

declare(strict_types=1);

namespace App\Models\Application\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $external_identifier
 */
trait ExternallyIdentifiable
{
    abstract public function application(): BelongsTo;

    protected function externalIdentifier(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->application?->guid}-{$this->type}-{$this->getKey()}"
        );
    }
}
