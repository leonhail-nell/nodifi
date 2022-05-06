<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccountNumber extends FlexibleDataTransferObject
{
    public string $financialInstitution;
}
