<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\OtherAssetType;
use App\Nodifi\Lixi\Resources\Asset;

class OtherAsset extends Asset
{
    public ?OtherAssetType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => OtherAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
