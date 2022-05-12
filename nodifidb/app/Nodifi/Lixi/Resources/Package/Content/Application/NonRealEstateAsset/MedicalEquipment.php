<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\MedicalEquipmentType;

class MedicalEquipment extends Asset
{
    public ?MedicalEquipmentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => MedicalEquipmentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
