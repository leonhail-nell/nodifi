<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DeliveryPoint extends LixiDataTransferObject
{
    public ?string $identifier;

    public ?string $identifierBarcode;

    public function formatted(): string
    {
        return trim("{$this->identifier} {$this->identifierBarcode}");
    }
}
