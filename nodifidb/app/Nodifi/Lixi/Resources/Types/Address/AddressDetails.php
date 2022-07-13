<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

abstract class AddressDetails extends LixiDataTransferObject
{
    abstract public function isValid(): bool;
}
