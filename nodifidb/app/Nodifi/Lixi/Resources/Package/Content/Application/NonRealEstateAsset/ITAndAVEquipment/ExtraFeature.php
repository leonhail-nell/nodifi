<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ITAndAVEquipment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExtraFeature extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $name;

    public string $specification;
}
