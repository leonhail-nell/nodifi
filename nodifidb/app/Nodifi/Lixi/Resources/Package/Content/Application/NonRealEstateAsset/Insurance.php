<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Insurance extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Insurance;
}
