<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingPurpose extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $description;

    public ?string $includesRefinancing;

    public ?string $lenderCode;
}
