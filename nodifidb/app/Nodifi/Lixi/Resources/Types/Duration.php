<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\DurationUnits;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Duration extends FlexibleDataTransferObject
{
    public ?int $length;

    public ?DurationUnits $units;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'units' => DurationUnits::tryFrom(data_get($parameters, 'units')),
        ]));
    }
}
