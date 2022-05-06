<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Guarantor extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Guarantor;
}
