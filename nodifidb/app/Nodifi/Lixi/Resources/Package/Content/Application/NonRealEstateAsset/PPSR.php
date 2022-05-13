<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\CollateralClass;
use App\Nodifi\Lixi\Enum\CollateralType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PPSR extends FlexibleDataTransferObject
{
    public ?CollateralClass $collateralClass;

    public ?CollateralType $collateralType;

    public ?Polar $PPSRegistrable;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealestateAsset\Registration[]|null */
    public ?array $registration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'collateralClass' => CollateralClass::tryFrom(data_get($parameters, 'collateralClass')),
            'collateralType' => CollateralType::tryFrom(data_get($parameters, 'collateralType')),
            'PPSRegistrable' => Polar::tryFrom(data_get($parameters, 'PPSRegistrable')),
        ]));
    }
}
