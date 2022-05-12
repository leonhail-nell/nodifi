<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\MobileComputingType;

class MobileComputing extends Asset
{
    public ?MobileComputingType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => MobileComputingType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
