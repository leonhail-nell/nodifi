<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class Exception extends DataTransferObject
{
    public string $exceptionDescription;

    public string $exceptionCode;
}
