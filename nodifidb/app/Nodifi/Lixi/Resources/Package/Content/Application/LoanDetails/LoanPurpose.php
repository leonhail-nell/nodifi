<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanPurpose extends FlexibleDataTransferObject
{
    public string $primaryPurpose;
}
