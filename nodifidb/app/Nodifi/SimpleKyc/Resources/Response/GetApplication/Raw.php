<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class Raw extends DataTransferObject
{
    public string $label;

    public string $value;
}
