<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\ItAndAvEquipmentType;

class ItAndAvEquipment extends Asset
{
    public ?ItAndAvEquipmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ItAndAvEquipmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
