<?php

namespace App\Nodifi\Lixi\Resources\Types\Signature;

use App\Nodifi\Lixi\Enum\CapacityType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Capacity extends FlexibleDataTransferObject
{
    public ?string $x_ParentEntity;

    public ?string $x_ProductSet;

    public ?CapacityType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => CapacityType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
