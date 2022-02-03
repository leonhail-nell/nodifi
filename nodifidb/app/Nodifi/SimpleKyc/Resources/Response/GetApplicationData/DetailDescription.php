<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class DetailDescription extends DataTransferObject
{
    public string $formCode;

    public string $description;
}
