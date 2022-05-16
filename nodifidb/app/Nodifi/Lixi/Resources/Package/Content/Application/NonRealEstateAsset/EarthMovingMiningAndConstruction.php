<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\EarthMovingMiningAndConstructionSubtype;
use App\Nodifi\Lixi\Enum\EarthMovingMiningAndConstructionType;

class EarthMovingMiningAndConstruction extends Vehicle
{
    public ?EarthMovingMiningAndConstructionSubtype $subtype;

    public ?EarthMovingMiningAndConstructionType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'subtype' => EarthMovingMiningAndConstructionSubtype::tryFrom(data_get($parameters, 'subtype')),
            'type' => EarthMovingMiningAndConstructionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
