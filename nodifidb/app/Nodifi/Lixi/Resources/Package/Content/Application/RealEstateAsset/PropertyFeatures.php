<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PropertyFeatures extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $allPropertyFeatures;

    public ?string $builtYear;

    public ?float $floorArea;

    public ?string $propertyDescription;
}
