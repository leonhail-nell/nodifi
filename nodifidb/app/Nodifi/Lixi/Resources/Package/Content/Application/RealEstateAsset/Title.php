<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Title extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $duplicateTitleIssued;

    public string $planType;

    public string $unit;
}
