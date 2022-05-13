<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContactPerson extends FlexibleDataTransferObject
{
    public ?string $x_ContactPerson;

    public ?string $role;
}
