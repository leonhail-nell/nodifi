<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class IssuedCapitalDetails extends DataTransferObject
{
    public IssuedCapitalItem $IssuedCapitalItem;
}
