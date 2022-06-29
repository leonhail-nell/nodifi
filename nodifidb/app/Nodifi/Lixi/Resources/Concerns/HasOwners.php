<?php

namespace App\Nodifi\Lixi\Resources\Concerns;

use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Illuminate\Support\Collection;

trait HasOwners
{
    /**
     * @return \Illuminate\Support\Collection<string, string>
     */
    public function ownership(?array $owners = null, bool $includeAll = false): Collection
    {
        if (is_null($owners)) {
            if (property_exists($this, 'percentOwned')) {
                $owners = optional($this->percentOwned)->owner;
            } elseif (property_exists($this, 'percentResponsible')) {
                $owners = optional($this->percentResponsible)->owner;
            }
        }

        return collect($owners ?: [])
            ->unless($includeAll, fn (Collection $owners) => $owners->filter(fn (Owner $owner) => $owner->percent > 0))
            ->mapWithKeys(fn (Owner $owner) => [
                $owner->x_Party => $owner->percent,
            ]);
    }
}
