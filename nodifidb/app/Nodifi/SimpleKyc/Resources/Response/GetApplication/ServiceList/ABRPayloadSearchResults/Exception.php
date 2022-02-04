<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Exception extends FlexibleDataTransferObject
{
    public string $exceptionDescription;

    public string $exceptionCode;
}
