<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class IssuedCapital extends DataTransferObject
{
    public string $documentNumber;

    public string $classCode;

    public string $classTitle;

    public string $sharesIssued;

    public string $totalPaidOnShares;

    public string $totalAmountDue;
}
