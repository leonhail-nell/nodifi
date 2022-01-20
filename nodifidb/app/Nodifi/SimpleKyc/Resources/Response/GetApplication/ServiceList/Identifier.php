<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class Identifier extends DataTransferObject
{
    public string $numberHeading;

    public int $number;
}
