<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Address;

class NonStandard extends AddressDetails
{
    public ?string $line1;

    public ?string $line2;

    public function toNodifi(): array
    {
        return [
            'street_number' => null,
            'street_name' => trim("{$this->line1} {$this->line2}"),
            'street_type' => null,
        ];
    }

    public function isValid(): bool
    {
        return false;
    }
}
