<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Instructions extends FlexibleDataTransferObject
{
    public ApplicationInstructions $applicationInstructions;
}
