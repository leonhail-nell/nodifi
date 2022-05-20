<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Insurance extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Insurance;

    public function references(): array
    {
        return [
            'x_Insurance',
        ];
    }
}
