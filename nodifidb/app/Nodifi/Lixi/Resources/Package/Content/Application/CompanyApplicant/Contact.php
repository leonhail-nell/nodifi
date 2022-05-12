<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Enum\InstantMessageApplication;
use App\Nodifi\Lixi\Resources\OfficePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact\ContactPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_MailingAddress;

    public ?string $x_RegisteredAddress;

    public ?string $email;

    public ?ContactPerson $contactPerson;

    public ?InstantMessageApplication $instantMessageApplication;

    public ?OfficePhone $officePhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'instantMessageApplication' => InstantMessageApplication::tryFrom(data_get($parameters, 'instantMessageApplication')),
        ]));
    }
}
