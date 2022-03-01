<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IdentifierSearchRequest extends FlexibleDataTransferObject
{
    public string $identifierType;

    public string $identifierValue;

    public string $history;
}
