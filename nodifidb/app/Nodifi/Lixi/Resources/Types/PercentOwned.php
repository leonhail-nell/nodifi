<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\Proportions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentOwned extends FlexibleDataTransferObject
{
    public ?Proportions $proportions;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'proportions' => Proportions::tryFrom(data_get($parameters, 'proportions')),
        ]));
    }
}
