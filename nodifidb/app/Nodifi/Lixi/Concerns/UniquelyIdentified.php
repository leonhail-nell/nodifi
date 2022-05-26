<?php

namespace App\Nodifi\Lixi\Concerns;

trait UniquelyIdentified
{
    public ?string $uniqueID;

    public function identifier(): ?string
    {
        return $this->uniqueID;
    }
}
