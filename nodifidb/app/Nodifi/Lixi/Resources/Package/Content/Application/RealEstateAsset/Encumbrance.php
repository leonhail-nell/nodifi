<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Encumbrance extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Title;

    public ?string $registrationDate;
}
