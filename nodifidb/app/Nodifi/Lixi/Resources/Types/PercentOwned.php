<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\Proportions;

class PercentOwned extends LixiDataTransferObject
{
    public ?Proportions $proportions;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'proportions' => Proportions::tryFrom(data_get($parameters, 'proportions')),
        ]));
    }
}
