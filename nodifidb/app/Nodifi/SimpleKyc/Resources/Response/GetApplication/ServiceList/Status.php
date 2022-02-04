<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Status extends FlexibleDataTransferObject
{
    public string $code;

    public string $description;

    public bool $isRegistered;
}
