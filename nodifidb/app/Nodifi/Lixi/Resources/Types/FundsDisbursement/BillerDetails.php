<?php

namespace App\Nodifi\Lixi\Resources\Types\FundsDisbursement;

use App\Nodifi\Lixi\LixiDataTransferObject;

class BillerDetails extends LixiDataTransferObject
{
    public ?string $billerCode;

    public ?string $billerName;

    public ?string $CRN;
}
