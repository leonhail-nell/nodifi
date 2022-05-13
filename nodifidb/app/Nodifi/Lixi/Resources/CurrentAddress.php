<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CurrentAddress extends FlexibleDataTransferObject
{
    public ?string $x_MailingAddress;

    public ?string $x_ResidentialAddress;
}
