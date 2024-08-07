<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Concerns;

trait HasDescription
{
    public function description(): ?string
    {
        if (property_exists($this, 'description')) {
            return $this->description;
        }

        return null;
    }
}
