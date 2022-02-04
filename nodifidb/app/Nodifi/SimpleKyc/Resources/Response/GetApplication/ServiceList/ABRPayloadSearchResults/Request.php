<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class Request extends DataTransferObject
{
    public IdentifierSearchRequest $identifierSearchRequest;
}
