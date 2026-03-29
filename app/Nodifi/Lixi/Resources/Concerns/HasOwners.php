<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Concerns;

use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Illuminate\Support\Collection;

trait HasOwners
{
    /**
     * @return \Illuminate\Support\Collection<string, float>
     */
    public function ownership(?iterable $owners = null): Collection
    {
        if (is_null($owners)) {
            if (property_exists($this, 'percentOwned')) {
                $owners = $this->percentOwned?->owner;
            } elseif (property_exists($this, 'percentResponsible')) {
                $owners = $this->percentResponsible?->owner;
            }
        }

        return collect($owners ?: [new Owner([
            '@x_Party' => 'Application',
            '@Percent' => 100,
        ])])->mapWithKeys(fn (Owner $owner) => [
            ($owner->x_Party ?? '') => (float) $owner->percent,
        ]);
    }
}
