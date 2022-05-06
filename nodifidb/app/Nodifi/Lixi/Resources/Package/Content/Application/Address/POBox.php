<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class POBox extends FlexibleDataTransferObject
{
    public string $exchange;

    public string $type;

    public string $number;
}
