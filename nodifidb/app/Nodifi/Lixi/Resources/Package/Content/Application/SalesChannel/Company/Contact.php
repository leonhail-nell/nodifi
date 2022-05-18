<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;

use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?ContactPerson $contactPerson;

    public ?string $email;

    public ?Phone $officeFax;

    public ?Phone $officePhone;

    public ?string $webAddress;

    public ?string $x_Address;
}
