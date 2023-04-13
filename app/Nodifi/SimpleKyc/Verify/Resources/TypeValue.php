<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TypeValue extends FlexibleDataTransferObject
{
    public string $type;

    public string $value;
}
