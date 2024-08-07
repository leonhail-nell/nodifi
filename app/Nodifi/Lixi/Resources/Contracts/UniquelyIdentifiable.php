<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

interface UniquelyIdentifiable
{
    public function identifier(): ?string;
}
