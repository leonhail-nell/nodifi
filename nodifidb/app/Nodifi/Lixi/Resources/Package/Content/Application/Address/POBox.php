<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class POBox extends FlexibleDataTransferObject
{
    public ?string $exchange;

    public ?string $number;

    public ?string $type;

    public function formatted(): string
    {
        return trim("{$this->type} {$this->number} {$this->exchange}");
    }
}
