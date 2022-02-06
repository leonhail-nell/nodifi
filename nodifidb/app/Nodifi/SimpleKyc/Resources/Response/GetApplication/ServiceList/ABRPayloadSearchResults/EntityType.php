<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityType extends FlexibleDataTransferObject
{
    public string $entityTypeCode;

    public string $entityDescription;
}
