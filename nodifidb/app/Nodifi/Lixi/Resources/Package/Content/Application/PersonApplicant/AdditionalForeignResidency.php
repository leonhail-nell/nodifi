<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalForeignResidency extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $countryOfResidence;
}
