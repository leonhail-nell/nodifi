<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Signature;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?string $email;

    public ?Phone $mobile;
}
