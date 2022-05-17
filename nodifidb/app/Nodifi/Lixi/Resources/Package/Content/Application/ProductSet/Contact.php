<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_MailingAddress;
}
