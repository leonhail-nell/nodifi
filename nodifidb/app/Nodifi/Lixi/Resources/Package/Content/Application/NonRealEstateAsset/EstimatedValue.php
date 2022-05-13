<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\EstimateBasisNonRealEstateAsset;
use App\Nodifi\Lixi\Resources\EstimatedValue as BaseEstimatedValue;

class EstimatedValue extends BaseEstimatedValue
{
    public ?EstimateBasisNonRealEstateAsset $estimateBasis;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'estimateBasis' => EstimateBasisNonRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
        ]));
    }
}
