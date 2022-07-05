<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class NonStandard extends LixiDataTransferObject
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
}
