<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Submit extends FlexibleDataTransferObject
{
    public string $assessmentType;

    public string $isAccountVariation;

    public ?string $isResubmission;
}
