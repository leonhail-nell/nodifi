<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExistingCustomer extends FlexibleDataTransferObject
{
    public ?string $customerNumber;
}
