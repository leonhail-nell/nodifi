<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class EntityType extends DataTransferObject
{
    public string $entityTypeCode;

    public string $entityDescription;
}
