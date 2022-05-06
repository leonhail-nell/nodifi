<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedCompany extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public ?string $companyName;

    public ?Contact $contact;
}
