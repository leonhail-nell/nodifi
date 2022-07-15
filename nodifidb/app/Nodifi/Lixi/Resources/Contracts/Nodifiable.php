<?php

namespace App\Nodifi\Lixi\Resources\Contracts;

interface Nodifiable
{
    public function toNodifi(): array;
}
