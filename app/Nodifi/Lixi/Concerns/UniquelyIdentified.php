<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

trait UniquelyIdentified
{
    public ?string $uniqueID;

    public function identifier(): string
    {
        return (string) $this->uniqueID;
    }
}
