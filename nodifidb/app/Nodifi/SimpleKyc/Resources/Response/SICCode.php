<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\DataTransferObject;

class SICCode extends DataTransferObject
{
    public string $Code;

    public string $Desc;
}
