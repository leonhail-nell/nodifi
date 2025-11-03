<?php

declare(strict_types=1);

namespace App\Models\Application\Concerns;

use App\Nodifi\Enum\Kinds;

trait InteractsWithKinds
{
    public function hasKind(Kinds\Kind|string ...$kinds): bool
    {
        if (is_null($this->kind_id)) {
            return false;
        }

        return in_array($this->kind_id, $kinds);
    }
}
