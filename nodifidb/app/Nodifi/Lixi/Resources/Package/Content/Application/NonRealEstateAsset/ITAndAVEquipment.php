<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\ITAndAVEquipmentType;

class ITAndAVEquipment extends Asset
{
    public ?ITAndAVEquipmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ITAndAVEquipmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
