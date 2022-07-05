<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class OutboardMotor extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $outboardMotorManufacturerNumber;
}
