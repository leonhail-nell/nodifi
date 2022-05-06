<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\HomePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\Mobile;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?CurrentAddress $currentAddress;

    public ?PreviousAddress $previousAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public $emailAddress;

    public ?HomePhone $homePhone;

    public ?Mobile $mobile;
}
