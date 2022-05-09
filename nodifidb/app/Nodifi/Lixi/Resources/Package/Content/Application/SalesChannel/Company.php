<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Resources\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Company extends FlexibleDataTransferObject
{
    public ?string $uniqueID;

    public ?string $ABN;

    public ?string $companyName;

    public Contact $contact;
}
