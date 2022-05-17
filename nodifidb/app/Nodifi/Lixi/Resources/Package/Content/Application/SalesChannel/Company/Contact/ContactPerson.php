<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company\Contact;

use App\Nodifi\Lixi\Enum\NameTitle;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContactPerson extends FlexibleDataTransferObject
{
    public ?string $x_ContactPerson;

    public ?NameTitle $nameTitle;

    public ?string $email;

    public ?string $firstName;

    public ?string $role;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
