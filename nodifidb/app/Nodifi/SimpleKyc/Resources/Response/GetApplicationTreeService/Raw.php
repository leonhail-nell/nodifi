<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService;

use Spatie\DataTransferObject\DataTransferObject;

class Raw extends DataTransferObject
{
    public string $label;

    public string $value;
}
