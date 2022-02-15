<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PreviousStateTerritory extends FlexibleDataTransferObject
{
    public string $number;

    public string $stateTerritoryCode;
}
