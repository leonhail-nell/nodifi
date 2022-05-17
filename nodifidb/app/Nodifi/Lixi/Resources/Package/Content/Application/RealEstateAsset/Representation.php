<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Representation extends FlexibleDataTransferObject
{
    public ?string $x_Conveyancer;

    public ?string $x_VendorConveyancer;
}
