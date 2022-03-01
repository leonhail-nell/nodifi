<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityStatus extends FlexibleDataTransferObject
{
    public string $entityStatusCode;

    public string $effectiveFrom;

    public string $effectiveTo;
}
