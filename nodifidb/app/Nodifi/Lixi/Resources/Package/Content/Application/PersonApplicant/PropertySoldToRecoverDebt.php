<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PropertySoldToRecoverDebt extends FlexibleDataTransferObject
{
    public string $acknowledgement;

    public string $details;
}
