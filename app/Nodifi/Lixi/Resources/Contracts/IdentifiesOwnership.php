<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

use Illuminate\Support\Collection;

interface IdentifiesOwnership
{
    /**
     * @return \Illuminate\Support\Collection<string, string>
     */
    public function ownership(?iterable $owners = null): Collection;
}
