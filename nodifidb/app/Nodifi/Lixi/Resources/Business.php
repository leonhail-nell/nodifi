<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    public ?string $industry;

    public ?string $industryCode;
}
