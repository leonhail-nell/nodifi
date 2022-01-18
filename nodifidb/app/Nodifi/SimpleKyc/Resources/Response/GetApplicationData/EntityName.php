<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class EntityName extends DataTransferObject
{
    public string $value;

    public string $from;

    public string $to;
}
