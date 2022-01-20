<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\DataTransferObject;

class ASICEntityClass extends DataTransferObject
{
    public string $code;

    public string $description;
}
