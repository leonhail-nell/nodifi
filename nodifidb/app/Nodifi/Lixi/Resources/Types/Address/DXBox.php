<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DXBox extends LixiDataTransferObject
{
    public ?string $exchange;

    public ?string $number;

    public ?string $provider;

    public function formatted(): string
    {
        return trim("{$this->provider} {$this->number} {$this->exchange}");
    }
}
