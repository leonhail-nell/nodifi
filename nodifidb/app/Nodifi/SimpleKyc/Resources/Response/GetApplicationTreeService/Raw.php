<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Raw extends FlexibleDataTransferObject
{
    public string $label;

    public string $value;
}
