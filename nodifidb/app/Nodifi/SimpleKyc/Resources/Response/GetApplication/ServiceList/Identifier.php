<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Identifier extends FlexibleDataTransferObject
{
    public string $numberHeading;

    public int $number;
}
