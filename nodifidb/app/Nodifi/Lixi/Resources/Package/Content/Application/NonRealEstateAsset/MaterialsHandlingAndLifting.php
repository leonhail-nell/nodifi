<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\MaterialsHandlingAndLiftingSubType;
use App\Nodifi\Lixi\Enum\MaterialsHandlingAndLiftingType;

class MaterialsHandlingAndLifting extends Asset
{
    public ?MaterialsHandlingAndLiftingSubType $subtype;

    public ?MaterialsHandlingAndLiftingType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'subtype' => MaterialsHandlingAndLiftingSubType::tryFrom(data_get($parameters, 'subtype')),
            'type' => MaterialsHandlingAndLiftingType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
