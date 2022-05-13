<?php

namespace App\Nodifi\Lixi\Resources\ProofOfIdentity;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MedicareCard extends FlexibleDataTransferObject
{
    public ?int $individualReferenceNumber;
}
