<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MainName extends FlexibleDataTransferObject
{
    public string $organisationName;

    public string $effectiveFrom;
}
