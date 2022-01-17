<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class PhoneNum extends DataTransferObject
{
    public string $AreaCode;

    public string $LocalNum;
}
