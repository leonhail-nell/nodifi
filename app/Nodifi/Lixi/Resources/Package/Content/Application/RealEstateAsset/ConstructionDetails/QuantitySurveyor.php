<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;

class QuantitySurveyor extends LixiDataTransferObject
{
    public ?string $x_QuantitySurveyor;

    public function references(): array
    {
        return [
            'x_QuantitySurveyor',
        ];
    }
}
