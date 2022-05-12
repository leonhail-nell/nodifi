<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Fee extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $uniqueID;

    public ?float $amount;

    public ?string $capitaliseFee;

    public ?string $description;

    public ?float $GSTAmount;

    public ?float $ITCAmount;

    public ?string $isDisclosed;

    public ?int $numberOfRepeats;

    public ?string $startDate;

    public ?string $type;

    public string $willNotBeRefundedConsent;
}
