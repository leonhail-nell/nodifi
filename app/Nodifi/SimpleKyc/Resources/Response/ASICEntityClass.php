<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICEntityClass extends FlexibleDataTransferObject
{
    public string $code;

    public string $description;
}
