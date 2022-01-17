<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ASICShares extends DataTransferObject
{
    public IssuedCapitalDetails $IssuedCapitalDetails;

    public $ShareHoldingsDetails;
}
