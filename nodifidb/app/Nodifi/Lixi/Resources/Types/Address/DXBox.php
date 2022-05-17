<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DXBox extends FlexibleDataTransferObject
{
    public ?string $exchange;

    public ?string $number;

    public ?string $provider;

    public function formatted(): string
    {
        return trim("{$this->provider} {$this->number} {$this->exchange}");
    }
}
