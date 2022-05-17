<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class UpdatePartyDetails extends FlexibleDataTransferObject
{
    public ?string $x_LoanParty;
}
