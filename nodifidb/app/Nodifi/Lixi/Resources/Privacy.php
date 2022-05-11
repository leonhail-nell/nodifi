<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Privacy extends FlexibleDataTransferObject
{
    public ?string $allowCreditCheck;

    public ?string $creditAuthoritySigned;

    public ?string $privacyActConsentSigned;

    public ?string $shareCreditContractWithGuarantors;
}
