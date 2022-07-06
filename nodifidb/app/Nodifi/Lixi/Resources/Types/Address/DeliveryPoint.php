<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DeliveryPoint extends LixiDataTransferObject
{
    public ?string $identifier;

    public ?string $identifierBarcode;

    public function toNodifi(): array
    {
        return [
            'street_number' => null,
            'street_name' => trim("{$this->identifier} {$this->identifierBarcode}"),
            'street_type' => null,
        ];
    }
}
