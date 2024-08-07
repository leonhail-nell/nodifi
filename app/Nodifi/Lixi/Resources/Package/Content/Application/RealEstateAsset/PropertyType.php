<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyType extends LixiDataTransferObject
{
    public ?string $categoryTypeName;

    public ?string $propertyTypeCode;

    public ?string $propertyTypeName;
}
