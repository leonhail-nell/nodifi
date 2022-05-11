<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProofOfIdentity extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $cardNumber;

    public string $documentNumber;

    public string $documentType;

    public ?string $expiryMonth;

    public ?string $expiryYear;
}
