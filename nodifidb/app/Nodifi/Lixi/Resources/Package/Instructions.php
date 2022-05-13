<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions;
use App\Nodifi\Lixi\Resources\Package\Instructions\ErrorInstructions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Instructions extends FlexibleDataTransferObject
{
    public ?AccountCreationInstructions $accountCreationInstructions;

    public ?ErrorInstructions $errorInstructions;
}
