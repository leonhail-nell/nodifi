<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IssuedCapitalItem extends FlexibleDataTransferObject
{
    public string $DocumentNum;

    public string $ClassCode;

    public string $ClassTitle;

    public string $SharesIssued;

    public string $TotalPaidOnShares;

    public string $TotalAmountDue;
}
