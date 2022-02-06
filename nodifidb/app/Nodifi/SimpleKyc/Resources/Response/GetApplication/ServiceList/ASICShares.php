<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICShares extends FlexibleDataTransferObject
{
    public IssuedCapitalDetails $IssuedCapitalDetails;

    public $ShareHoldingsDetails;
}
