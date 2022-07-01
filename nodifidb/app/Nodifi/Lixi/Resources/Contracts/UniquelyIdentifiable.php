<?php

namespace App\Nodifi\Lixi\Resources\Contracts;

interface UniquelyIdentifiable
{
    public function identifier(): ?string;
}
