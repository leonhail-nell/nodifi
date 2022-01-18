<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class TradingName extends DataTransferObject
{
    public string $name;

    public string $effectiveFrom;

    public string $effectiveTo;
}
