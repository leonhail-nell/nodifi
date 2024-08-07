<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Address;

class DeliveryPoint extends AddressDetails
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

    public function isValid(): bool
    {
        return false;
    }
}
