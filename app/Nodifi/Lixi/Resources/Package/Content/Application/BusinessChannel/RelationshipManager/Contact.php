<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact\EmailAddress[]|null */
    public ?array $emailAddress;

    public ?Phone $mobile;

    public ?Phone $officePhone;
}
