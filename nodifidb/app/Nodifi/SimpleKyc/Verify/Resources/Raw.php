<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Raw extends FlexibleDataTransferObject
{
    public string $label;

    public string $value;
}
