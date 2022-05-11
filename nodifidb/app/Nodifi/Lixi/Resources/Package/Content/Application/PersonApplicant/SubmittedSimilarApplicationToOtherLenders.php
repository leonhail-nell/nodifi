<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SubmittedSimilarApplicationToOtherLenders extends FlexibleDataTransferObject
{
    public string $acknowledgement;

    public string $details;
}
