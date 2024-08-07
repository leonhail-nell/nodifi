<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Address;

class DXBox extends AddressDetails
{
    public ?string $exchange;

    public ?string $number;

    public ?string $provider;

    public function toNodifi(): array
    {
        return [
            'street_number' => null,
            'street_name' => trim("{$this->provider} {$this->number} {$this->exchange}"),
            'street_type' => null,
        ];
    }

    public function isValid(): bool
    {
        return false;
    }
}
