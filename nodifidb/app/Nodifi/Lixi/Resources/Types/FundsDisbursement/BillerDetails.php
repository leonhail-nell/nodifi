<?php

namespace App\Nodifi\Lixi\Resources\Types\FundsDisbursement;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BillerDetails extends FlexibleDataTransferObject
{
    public ?string $billerCode;

    public ?string $billerName;

    public ?string $CRN;
}
