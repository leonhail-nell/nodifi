<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use App\Nodifi\Lixi\Enum\PoBoxType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class POBox extends FlexibleDataTransferObject
{
    public ?string $exchange;

    public ?string $number;

    public ?PoBoxType $type;

    public function __consntruct(array $parameters = [])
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
