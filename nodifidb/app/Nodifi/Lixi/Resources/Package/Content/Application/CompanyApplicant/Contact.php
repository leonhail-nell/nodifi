<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\InstantMessageApplication;
use App\Nodifi\Lixi\Resources\OfficePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact\ContactPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_MailingAddress;

    public ?string $x_RegisteredAddress;

    public ?string $email;

    public ?ContactPerson $contactPerson;

    public ?InstantMessageApplication $instantMessageApplication;

    public ?OfficePhone $officePhone;
}
