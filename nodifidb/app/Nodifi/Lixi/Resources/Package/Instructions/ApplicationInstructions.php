<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions;

use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Submit;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ApplicationInstructions extends FlexibleDataTransferObject
{
    public ?Submit $submit;
}
