<?php

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class UltimateOwnership extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\NaturalPerson[] */
    public array $naturalPeople;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\HoldingEntity[] */
    public array $holdingEntities;
}
