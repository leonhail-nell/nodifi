<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MasterAgreement extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public float $approvedLimit;

    public string $dateOfExecution;

    public string $description;

    public string $endDate;

    public float $masterFacilityLimit;

    public string $productCode;

    public string $productName;

    public string $purpose;

    public string $status;

    public string $type;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement\Security[] */
    public $security;
}
