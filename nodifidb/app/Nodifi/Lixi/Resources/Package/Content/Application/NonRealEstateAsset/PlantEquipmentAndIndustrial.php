<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\PlantEquipmentAndIndustrialType;

class PlantEquipmentAndIndustrial extends Asset
{
    public ?PlantEquipmentAndIndustrialType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => PlantEquipmentAndIndustrialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
