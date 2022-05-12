<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\AgriculturalAssetType;

class AgriculturalAsset extends Vehicle
{
    public ?AgriculturalAssetType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => AgriculturalAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
