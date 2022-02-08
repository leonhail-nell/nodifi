<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\Address;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Member extends FlexibleDataTransferObject
{
    public string $FirstName;

    public string $Surname;

    public Address $Address;
}
