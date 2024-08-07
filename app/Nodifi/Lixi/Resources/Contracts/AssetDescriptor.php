<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

interface AssetDescriptor
{
    public function description(): ?string;
}
