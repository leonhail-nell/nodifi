<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PhoneNum extends FlexibleDataTransferObject
{
    public string $AreaCode;

    public string $LocalNum;
}
