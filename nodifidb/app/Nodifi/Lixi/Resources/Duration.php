<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Enum\DurationUnit;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Duration extends FlexibleDataTransferObject
{
    public int $length;

    public ?DurationUnit $units;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'units' => DurationUnit::tryFrom(data_get($parameters, 'units')),
        ]));
    }
}
