<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\VehicleSubType;
use App\Nodifi\Lixi\Enum\VehicleType;

class MotorVehicle extends Vehicle
{
    public ?string $body;

    public ?string $colour;

    public ?VehicleSubType $subtype;

    public ?VehicleType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'subtype' => VehicleSubType::tryFrom(data_get($parameters, 'subtype')),
            'type' => VehicleType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
