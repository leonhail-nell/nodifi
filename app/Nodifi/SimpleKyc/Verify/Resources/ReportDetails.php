<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReportDetails extends FlexibleDataTransferObject
{
    public string $businessNumber;

    public string $skycReference;

    public string $customerReference;

    public string $createdOn;

    public string $userId;

    public string $userGroup;

    public string $primaryCustomer;
}
