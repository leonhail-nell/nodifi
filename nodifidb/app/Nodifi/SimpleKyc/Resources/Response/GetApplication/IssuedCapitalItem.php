<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class IssuedCapitalItem extends DataTransferObject
{
    public string $DocumentNum;

    public string $ClassCode;

    public string $ClassTitle;

    public string $SharesIssued;

    public string $TotalPaidOnShares;

    public string $TotalAmountDue;
}
