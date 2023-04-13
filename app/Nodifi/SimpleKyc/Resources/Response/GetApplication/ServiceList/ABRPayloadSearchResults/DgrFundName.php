<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DgrFundName extends FlexibleDataTransferObject
{
    public string $organisationName;

    public int $score;

    public string $isCurrentIndicator;
}
