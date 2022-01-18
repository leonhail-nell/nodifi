<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class ReportDetails extends DataTransferObject
{
    public string $businessNumber;

    public string $skycReference;

    public string $customerReference;

    public string $createdOn;

    public string $userId;

    public string $userGroup;

    public string $primaryCustomer;
}
