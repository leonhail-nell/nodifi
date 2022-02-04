<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class IdentifierSearchRequest extends DataTransferObject
{
    public string $identifierType;

    public string $identifierValue;

    public string $history;
}
