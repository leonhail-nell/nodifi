<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\Resources\OfficePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public string $email;

    public ?ContactPerson $contactPerson;

    public OfficePhone $officePhone;
}
