<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Encumbrance extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Title;

    public string $registrationDate;
}
