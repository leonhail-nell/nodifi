<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class Header extends DataTransferObject
{
    public string $ProductName;

    public string $ProductCode;

    public string $TicketKey;

    public string $LookupMethod;

    public string $LookupValue;
}
