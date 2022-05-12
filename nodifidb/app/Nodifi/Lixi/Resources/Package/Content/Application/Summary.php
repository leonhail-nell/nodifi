<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Summary extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Fee[]|null */
    public ?array $fee;
}
