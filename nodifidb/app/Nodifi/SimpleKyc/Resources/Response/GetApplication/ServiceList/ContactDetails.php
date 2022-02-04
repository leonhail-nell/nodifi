<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\PhoneNum;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContactDetails extends FlexibleDataTransferObject
{
    public PhoneNum $PhoneNum;

    public string $Website;
}
