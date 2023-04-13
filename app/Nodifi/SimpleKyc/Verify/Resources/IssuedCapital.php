<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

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
