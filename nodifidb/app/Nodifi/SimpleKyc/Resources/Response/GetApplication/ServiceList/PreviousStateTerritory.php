<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class PreviousStateTerritory extends DataTransferObject
{
    public string $number;

    public string $stateTerritoryCode;
}
