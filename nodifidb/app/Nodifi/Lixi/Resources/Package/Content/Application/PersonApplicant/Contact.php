<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Resources\Contact as BaseContact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;

class Contact extends BaseContact
{
    public ?PreferredContact $preferredContact;

    public ?CurrentAddress $currentAddress;

    public ?PreviousAddress $previousAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public ?array $emailAddress;
}
