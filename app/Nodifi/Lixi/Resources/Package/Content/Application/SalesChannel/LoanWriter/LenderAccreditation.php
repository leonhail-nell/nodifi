<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

use App\Nodifi\Lixi\LixiDataTransferObject;

class LenderAccreditation extends LixiDataTransferObject
{
    public ?string $accreditationNumber;

    public ?string $accreditationType;
}
