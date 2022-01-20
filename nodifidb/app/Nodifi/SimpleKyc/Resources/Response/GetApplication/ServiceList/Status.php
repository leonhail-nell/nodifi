<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class Status extends DataTransferObject
{
    public string $code;

    public string $description;

    public bool $isRegistered;
}
