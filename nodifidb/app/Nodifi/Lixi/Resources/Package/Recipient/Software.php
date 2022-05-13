<?php

namespace App\Nodifi\Lixi\Resources\Package\Recipient;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Software extends FlexibleDataTransferObject
{
    public ?string $environment;
}
