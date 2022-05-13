<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedCompany extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABN;

    public ?string $businessName;

    public ?string $companyName;

    public ?Contact $contact;
}
