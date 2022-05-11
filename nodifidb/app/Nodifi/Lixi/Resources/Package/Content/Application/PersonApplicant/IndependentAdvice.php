<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IndependentAdvice extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Advisor;
}
