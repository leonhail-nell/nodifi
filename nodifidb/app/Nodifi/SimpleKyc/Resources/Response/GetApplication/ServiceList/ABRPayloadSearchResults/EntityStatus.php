<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class EntityStatus extends DataTransferObject
{
    public string $entityStatusCode;

    public string $effectiveFrom;

    public string $effectiveTo;
}
