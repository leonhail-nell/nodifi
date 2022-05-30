<?php

namespace App\Nodifi\Lixi\Resources\Concerns;

use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Illuminate\Support\Collection;

trait IdentifiesOwnership
{
    /**
     * @return \Illuminate\Support\Collection<string, string>
     */
    public function ownership(array $owners = []): Collection
    {
        return collect($owners)->mapWithKeys(fn (Owner $owner) => [
            $owner->x_Party => $owner->percent,
        ]);
    }
}
