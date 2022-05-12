<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\HomePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\Mobile;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\WorkPhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_MailingAddress;

    public ?string $x_RegisteredAddress;

    public ?string $email;

    public ?ContactPerson $contactPerson;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public ?array $emailAddress;

    public ?string $webAddress;

    public ?string $preferredContact;

    public ?OfficePhone $officePhone;

    public ?OfficeFax $officeFax;

    public ?WorkPhone $workPhone;

    public ?Mobile $mobile;

    public ?HomePhone $homePhone;
}
