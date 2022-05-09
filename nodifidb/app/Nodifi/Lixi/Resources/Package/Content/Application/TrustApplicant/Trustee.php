<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Trustee extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Trustee;
}
