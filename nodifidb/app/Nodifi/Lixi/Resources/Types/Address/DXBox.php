<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DXBox extends LixiDataTransferObject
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
}
