<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\ResidentialType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Residential extends FlexibleDataTransferObject
{
    public ?Polar $displayHome;

    public ?ResidentialType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'displayHome' => Polar::tryFrom(data_get($parameters, 'displayHome')),
            'type' => ResidentialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
