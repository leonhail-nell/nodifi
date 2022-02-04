<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DetailDescription extends FlexibleDataTransferObject
{
    public string $formCode;

    public string $description;
}
