<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SICCode extends FlexibleDataTransferObject
{
    public string $Code;

    public string $Desc;
}
