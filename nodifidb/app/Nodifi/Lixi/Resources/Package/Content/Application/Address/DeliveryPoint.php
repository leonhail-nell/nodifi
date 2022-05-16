<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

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
