<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\OfficeEquipmentType;

class OfficeEquipment extends Asset
{
    public ?OfficeEquipmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => OfficeEquipmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
