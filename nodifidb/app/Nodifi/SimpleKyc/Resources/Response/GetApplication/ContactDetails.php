<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ContactDetails extends DataTransferObject
{
    public ASICContactAddress $ASICContactAddress;

    public PhoneNum $PhoneNum;

    public string $Email;

    public string $Website;
}
