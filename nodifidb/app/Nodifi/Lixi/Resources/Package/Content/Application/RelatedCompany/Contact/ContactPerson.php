<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;

use App\Nodifi\Lixi\Resources\PersonName;

class ContactPerson extends PersonName
{
    public ?string $x_ContactPerson;

    public ?string $role;

    public ?string $email;
}
