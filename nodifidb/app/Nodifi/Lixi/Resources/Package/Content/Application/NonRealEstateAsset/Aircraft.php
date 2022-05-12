<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\AircraftType;

class Aircraft extends Vehicle
{
    public ?AircraftType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => AircraftType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
