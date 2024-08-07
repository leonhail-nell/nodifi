<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Signature;

use App\Nodifi\Lixi\Enum\CapacityType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Capacity extends LixiDataTransferObject
{
    public ?CapacityType $type;

    public ?string $x_ParentEntity;

    public ?string $x_ProductSet;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => CapacityType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_ParentEntity',
            'x_ProductSet',
        ];
    }
}
