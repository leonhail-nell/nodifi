<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContactPerson extends FlexibleDataTransferObject
{
    public ?string $x_ContactPerson;

    public ?string $firstName;

    public ?string $nameTitle;

    public ?string $role;

    public ?string $surname;
}
