<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Standard extends FlexibleDataTransferObject
{
    public ?string $buildingName;

    public ?string $levelType;

    public ?string $level;

    public string $streetNumber;

    public string $streetName;

    public string $streetType;
}
