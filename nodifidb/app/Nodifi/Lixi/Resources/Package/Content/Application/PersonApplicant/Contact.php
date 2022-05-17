<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\PreferredContactPerson;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PostSettlementAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?CurrentAddress $currentAddress;

    public ?Phone $faxNumber;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?Phone $workPhone;

    public ?PostSettlementAddress $postSettlementAddress;

    public ?PreferredContactPerson $preferredContact;

    public ?PreviousAddress $previousAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public ?array $emailAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PriorAddress[]|null */
    public ?array $priorAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'preferredContact' => PreferredContactPerson::tryFrom(data_get($parameters, 'preferredContact')),
        ]));
    }
}
