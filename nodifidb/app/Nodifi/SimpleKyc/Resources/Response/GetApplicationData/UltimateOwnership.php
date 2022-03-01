<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class UltimateOwnership extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\NaturalPeople[] */
    public array $naturalPeople;

    public $holdingEntities;
}
