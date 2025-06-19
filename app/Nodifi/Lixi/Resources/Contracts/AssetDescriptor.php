<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

use App\Nodifi\Contracts\AsSecurity;
use App\Nodifi\Enum\Kinds\Purchase;

interface AssetDescriptor extends AsSecurity
{
    public function description(): ?string;

    public function purchaseKind(): Purchase;
}
