<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;

use App\Nodifi\Lixi\Enum\ContactEmailType;
use App\Nodifi\Lixi\Enum\PreferredContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?string $x_MailingAddress;

    public ?ContactEmailType $emailType;

    public ?Phone $faxNumber;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?Phone $workPhone;

    public ?PreferredContactPerson $preferredContact;

    public ?string $email;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'emailType' => ContactEmailType::tryFrom(data_get($parameters, 'emailType')),
            'preferredContact' => PreferredContactPerson::tryFrom(data_get($parameters, 'preferredContact')),
        ]));
    }
}
