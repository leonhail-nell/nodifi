<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

interface Nodifiable
{
    public function toNodifi(): array;
}
