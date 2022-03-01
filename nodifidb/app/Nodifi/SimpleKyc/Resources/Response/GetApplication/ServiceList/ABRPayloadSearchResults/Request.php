<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Request extends FlexibleDataTransferObject
{
    public IdentifierSearchRequest $identifierSearchRequest;
}
