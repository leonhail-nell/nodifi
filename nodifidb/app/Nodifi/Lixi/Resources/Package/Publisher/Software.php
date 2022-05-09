<?php

namespace App\Nodifi\Lixi\Resources\Package\Publisher;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Software extends FlexibleDataTransferObject
{
    public string $LIXICode;

    public ?string $description;

    public ?string $name;
}
