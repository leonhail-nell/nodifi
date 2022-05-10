<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CurrentAddress extends FlexibleDataTransferObject
{
    public string $housingStatus;

    public ?string $x_ResidentialAddress;

    public ?string $startDate;
}
