<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Equipment extends FlexibleDataTransferObject
{
    public string $type;

    public ?string $condition;

    public ?int $quantity;

    public ?string $serialNumber;
}
