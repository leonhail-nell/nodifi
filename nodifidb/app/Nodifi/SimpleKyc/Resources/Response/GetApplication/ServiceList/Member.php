<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\Address;
use Spatie\DataTransferObject\DataTransferObject;

class Member extends DataTransferObject
{
    public string $FirstName;

    public string $Surname;

    public Address $Address;
}
