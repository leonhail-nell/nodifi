<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class OutboardMotor extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $outboardMotorManufacturerNumber;
}
