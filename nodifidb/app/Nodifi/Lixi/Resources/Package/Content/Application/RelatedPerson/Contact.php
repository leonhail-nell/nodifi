<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\ContactEmailType;
use App\Nodifi\Lixi\Enum\PreferredContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?string $email;

    public ?ContactEmailType $emailType;

    public ?Phone $faxNumber;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?PreferredContactPerson $preferredContact;

    public ?Phone $workPhone;

    public ?string $x_Address;

    public ?string $x_MailingAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'emailType' => ContactEmailType::tryFrom(data_get($parameters, 'emailType')),
            'preferredContact' => PreferredContactPerson::tryFrom(data_get($parameters, 'preferredContact')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Address',
            'x_MailingAddress',
        ];
    }
}
