<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\ResidentialType;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Residential extends FlexibleDataTransferObject
{
    public ?YesNo $displayHome;

    public ?string $otherResidentialDetails;

    public ?ResidentialType $type;

    public ?YesNo $willOwn25PercentOfComplex;

    public ?YesNo $willOwn3UnitsInComplex;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'displayHome' => YesNo::tryFrom(data_get($parameters, 'displayHome')),
            'type' => ResidentialType::tryFrom(data_get($parameters, 'type')),
            'willOwn25PercentOfComplex' => YesNo::tryFrom(data_get($parameters, 'willOwn25PercentOfComplex')),
            'willOwn3UnitsInComplex' => YesNo::tryFrom(data_get($parameters, 'willOwn3UnitsInComplex')),
        ]));
    }
}
