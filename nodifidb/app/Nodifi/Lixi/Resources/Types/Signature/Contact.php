<?php

namespace App\Nodifi\Lixi\Resources\Types\Signature;

use App\Nodifi\Lixi\Resources\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?Phone $mobile;

    public ?string $email;
}
