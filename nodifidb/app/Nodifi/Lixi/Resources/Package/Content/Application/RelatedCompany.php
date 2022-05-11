<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedCompany extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $AFSLNumber;

    public ?string $ABN;

    public ?string $businessName;

    public ?string $businessNameSameAsCompanyName;

    public ?string $businessStructure;

    public ?string $companyName;

    public ?Contact $contact;

    public ?string $trusteeType;
}
