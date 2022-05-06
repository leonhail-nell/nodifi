<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Duration extends FlexibleDataTransferObject
{
    public int $length;

    public string $units;
}
