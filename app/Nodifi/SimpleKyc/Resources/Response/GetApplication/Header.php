<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Header extends FlexibleDataTransferObject
{
    public string $ProductName;

    public string $ProductCode;

    public string $TicketKey;

    public string $LookupMethod;

    public string $LookupValue;
}
