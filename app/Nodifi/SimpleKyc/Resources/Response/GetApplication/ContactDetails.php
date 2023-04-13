<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Resources\Response\ASICAddress;
use App\Nodifi\SimpleKyc\Resources\Response\PhoneNum;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContactDetails extends FlexibleDataTransferObject
{
    public ?ASICAddress $ASICContactAddress;

    public ?PhoneNum $PhoneNum;

    public ?string $Email;

    public ?string $Website;
}
