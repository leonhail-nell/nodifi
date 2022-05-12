<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Asset extends FlexibleDataTransferObject
{
    public ?string $description;
}
