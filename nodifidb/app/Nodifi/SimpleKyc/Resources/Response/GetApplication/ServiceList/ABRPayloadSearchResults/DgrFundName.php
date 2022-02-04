<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\DataTransferObject;

class DgrFundName extends DataTransferObject
{
    public string $organisationName;

    public int $score;

    public string $isCurrentIndicator;
}
