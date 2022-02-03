<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class UltimateOwnership extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\NaturalPeople[] */
    public array $naturalPeople;

    public $holdingEntities;
}
