<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\PreferredContactPerson;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PostSettlementAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?CurrentAddress $currentAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public ?array $emailAddress;

    public ?Phone $faxNumber;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?PostSettlementAddress $postSettlementAddress;

    public ?PreferredContactPerson $preferredContact;

    public ?PreviousAddress $previousAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PriorAddress[]|null */
    public ?array $priorAddress;

    public ?Phone $workPhone;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'preferredContact' => PreferredContactPerson::tryFrom(data_get($parameters, 'preferredContact')),
        ]));
    }
}
