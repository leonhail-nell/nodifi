<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\PhoneNum;
use Spatie\DataTransferObject\DataTransferObject;

class ContactDetails extends DataTransferObject
{
    public PhoneNum $PhoneNum;

    public string $Website;
}
