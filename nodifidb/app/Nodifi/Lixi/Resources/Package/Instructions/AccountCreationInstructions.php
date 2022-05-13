<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions;

use App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions\Submit;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccountCreationInstructions extends FlexibleDataTransferObject
{
    public ?Submit $submit;
}
