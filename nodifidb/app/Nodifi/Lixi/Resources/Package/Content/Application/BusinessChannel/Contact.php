<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?ContactPerson $contactPerson;

    public ?Phone $officeFax;

    public ?Phone $officePhone;

    public ?string $email;

    public ?string $webAddress;
}
