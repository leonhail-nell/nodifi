<?php

namespace App\Nodifi\Lixi\Resources\Types\FundsDisbursement;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BillerDetails extends FlexibleDataTransferObject
{
    public ?string $CRN;

    public ?string $billerCode;

    public ?string $billerName;
}
