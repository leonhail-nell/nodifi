<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\HospitalityAndLeisureType;

class HospitalityAndLeisure extends Asset
{
    public ?HospitalityAndLeisureType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => HospitalityAndLeisureType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
