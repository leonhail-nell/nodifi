<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Representation extends LixiDataTransferObject
{
    public ?string $x_Conveyancer;

    public ?string $x_VendorConveyancer;

    public function references(): array
    {
        return [
            'x_Conveyancer',
            'x_VendorConveyancer',
        ];
    }
}
