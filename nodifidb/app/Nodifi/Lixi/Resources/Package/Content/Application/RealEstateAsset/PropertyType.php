<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PropertyType extends FlexibleDataTransferObject
{
    public ?string $categoryTypeName;

    public ?string $propertyTypeCode;

    public ?string $propertyTypeName;
}
