<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class MainName extends DataTransferObject
{
    public string $organisationName;

    public string $effectiveFrom;
}
