<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExtraFeature extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $name;

    public string $description;
}
