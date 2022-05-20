<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\DurationUnits;

class Duration extends LixiDataTransferObject
{
    public ?int $length;

    public ?DurationUnits $units;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'units' => DurationUnits::tryFrom(data_get($parameters, 'units')),
        ]));
    }
}
