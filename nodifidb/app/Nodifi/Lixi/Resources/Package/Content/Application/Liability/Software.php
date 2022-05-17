<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Software extends FlexibleDataTransferObject
{
    public ?string $description;

    public ?string $name;
}
