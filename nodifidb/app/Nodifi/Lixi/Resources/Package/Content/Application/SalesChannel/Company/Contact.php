<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;

use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company\Contact\ContactPerson;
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
