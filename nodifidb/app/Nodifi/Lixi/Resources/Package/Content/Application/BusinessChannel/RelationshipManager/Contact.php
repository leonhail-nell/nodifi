<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager;

use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?Phone $mobile;

    public ?Phone $officePhone;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact\EmailAddress[]|null */
    public ?array $emailAddress;
}
