<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use App\Nodifi\Lixi\Resources\PersonName;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedPerson extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $dateOfBirth;

    public ?Contact $contact;

    public ?PersonName $personName;

    public ?Employment $employment;
}
