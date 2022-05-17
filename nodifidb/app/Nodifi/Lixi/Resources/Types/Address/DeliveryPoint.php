<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DeliveryPoint extends FlexibleDataTransferObject
{
    public ?string $identifier;

    public ?string $identifierBarcode;

    public function formatted(): string
    {
        return trim("{$this->identifier} {$this->identifierBarcode}");
    }
}
