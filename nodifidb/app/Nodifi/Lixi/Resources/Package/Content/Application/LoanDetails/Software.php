<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Software extends LixiDataTransferObject
{
    public ?string $description;

    public ?string $name;
}
