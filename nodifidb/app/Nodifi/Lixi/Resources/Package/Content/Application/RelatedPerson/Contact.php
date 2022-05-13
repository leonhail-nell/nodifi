<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;

use App\Nodifi\Lixi\Resources\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?string $x_MailingAddress;

    public ?string $email;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?Phone $workPhone;
}
