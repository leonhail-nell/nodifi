<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Enum\InstantMessageApplication;
use App\Nodifi\Lixi\Enum\PreferredContact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?PreferredContact $preferredContact;

    public ?CurrentAddress $currentAddress;

    /** @var \App\Nodifi\Lixi\Resources\EmailAddress[]|null */
    public ?array $emailAddress;

    public ?Phone $homePhone;

    public ?InstantMessageApplication $instantMessageApplication;

    public ?Phone $mobile;

    public ?Phone $workPhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'preferredContact' => PreferredContact::tryFrom(data_get($parameters, 'preferredContact')),
            'instantMessageApplication' => InstantMessageApplication::tryFrom(data_get($parameters, 'instantMessageApplication')),
        ]));
    }
}
