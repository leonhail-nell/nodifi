<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccountNumber extends FlexibleDataTransferObject
{
    public ?string $accountName;

    public ?string $accountNumber;

    public ?string $BSB;

    public string $financialInstitution;
}
