<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Residential extends FlexibleDataTransferObject
{
    public ?string $displayHome;

    public string $type;
}
