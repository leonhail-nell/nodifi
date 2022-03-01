<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IssuedCapital extends FlexibleDataTransferObject
{
    public string $documentNumber;

    public string $classCode;

    public string $classTitle;

    public string $sharesIssued;

    public string $totalPaidOnShares;

    public string $totalAmountDue;
}
