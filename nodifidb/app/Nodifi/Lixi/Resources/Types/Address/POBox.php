<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\Enum\PoBoxType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class POBox extends FlexibleDataTransferObject
{
    public ?PoBoxType $type;

    public ?string $exchange;

    public ?string $number;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => PoBoxType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function formatted(): string
    {
        return trim("{$this->type} {$this->number} {$this->exchange}");
    }
}
