<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\CleaningEquipmentType;

class CleaningEquipment extends Asset
{
    public ?CleaningEquipmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => CleaningEquipmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
