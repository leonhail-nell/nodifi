<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Resources\Response\ASICAddress;
use Spatie\DataTransferObject\DataTransferObject;

class ContactDetails extends DataTransferObject
{
    public ?ASICAddress $ASICContactAddress;

    public PhoneNum $PhoneNum;

    public string $Email;

    public string $Website;
}
