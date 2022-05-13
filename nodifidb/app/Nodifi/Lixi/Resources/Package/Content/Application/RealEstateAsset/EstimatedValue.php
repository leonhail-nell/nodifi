<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\EstimateBasisRealEstateAsset;
use App\Nodifi\Lixi\Resources\EstimatedValue as BaseEstimatedValue;

class EstimatedValue extends BaseEstimatedValue
{
    public ?EstimateBasisRealEstateAsset $estimateBasis;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'estimateBasis' => EstimateBasisRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
        ]));
    }
}
