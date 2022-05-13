<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OutboardMotor extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $outboardMotorManufacturerNumber;
}
