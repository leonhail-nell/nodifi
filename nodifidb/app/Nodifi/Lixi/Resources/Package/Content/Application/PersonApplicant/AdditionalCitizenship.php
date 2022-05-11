<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalCitizenship extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $countryOfCitizenship;
}
