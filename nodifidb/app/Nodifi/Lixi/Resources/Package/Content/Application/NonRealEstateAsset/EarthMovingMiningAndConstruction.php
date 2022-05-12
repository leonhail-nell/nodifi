<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\EarthMovingMiningAndConstructionSubType;
use App\Nodifi\Lixi\Enum\EarthMovingMiningAndConstructionType;

class EarthMovingMiningAndConstruction extends Vehicle
{
    public ?EarthMovingMiningAndConstructionSubType $subtype;

    public ?EarthMovingMiningAndConstructionType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'subtype' => EarthMovingMiningAndConstructionSubType::tryFrom(data_get($parameters, 'subtype')),
            'type' => EarthMovingMiningAndConstructionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
