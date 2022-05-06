<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonStandard extends FlexibleDataTransferObject
{
    public ?string $line1;

    public ?string $line2;
}
